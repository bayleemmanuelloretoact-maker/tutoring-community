<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\TutoringSession;
use Illuminate\Http\Request;

class TutoringSessionController extends Controller
{
    private function rules(): array
    {
        return [
            'subject_name' => ['required', 'string', 'max:100'],
            'title'        => ['required', 'string', 'max:150'],
            'description'  => ['nullable', 'string', 'max:2000'],
            'session_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time'   => ['required', 'date_format:H:i'],
            'end_time'     => ['required', 'date_format:H:i', 'after:start_time'],
            'location'     => ['required', 'string', 'max:150'],
            'max_students' => ['required', 'integer', 'min:3', 'max:100'],
        ];
    }

    private function authorizeOwner(TutoringSession $session): void
    {
        abort_unless(
            auth()->id() === $session->user_id || auth()->user()->role === 'admin',
            403
        );
    }

    // Finds the subject by name, or creates it if it's new (e.g. PATHFIT)
    private function resolveSubject(array $data): array
    {
        $subject = Subject::firstOrCreate(['name' => trim($data['subject_name'])]);
        $data['subject_id'] = $subject->id;
        unset($data['subject_name']);

        return $data;
    }

    // READ: list with search and subject filter
    public function index(Request $request)
    {
        $sessions = TutoringSession::with(['host', 'subject'])
            ->withCount('bookings')
            ->whereDate('session_date', '>=', today())
            ->when($request->subject_id, fn ($q, $id) => $q->where('subject_id', $id))
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->paginate(9)
            ->withQueryString();

        $subjects = Subject::orderBy('name')->get();

        return view('tutoring-sessions.index', compact('sessions', 'subjects'));
    }

    // CREATE (form)
    public function create()
    {
        $subjects = Subject::orderBy('name')->get();

        return view('tutoring-sessions.create', compact('subjects'));
    }

    // CREATE (save)
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data = $this->resolveSubject($data);
        $data['user_id'] = auth()->id();
        $data['min_students'] = 3;

        TutoringSession::create($data);

        return redirect()->route('tutoring-sessions.index')
            ->with('success', 'Tutoring session posted!');
    }

    // READ (one session)
    public function show(TutoringSession $tutoring_session)
    {
        $tutoring_session->load(['host', 'subject', 'bookings.user']);

        return view('tutoring-sessions.show', ['session' => $tutoring_session]);
    }

    // UPDATE (form)
    public function edit(TutoringSession $tutoring_session)
    {
        $this->authorizeOwner($tutoring_session);
        $tutoring_session->load('subject');
        $subjects = Subject::orderBy('name')->get();

        return view('tutoring-sessions.edit', [
            'session'  => $tutoring_session,
            'subjects' => $subjects,
        ]);
    }

    // UPDATE (save)
    public function update(Request $request, TutoringSession $tutoring_session)
    {
        $this->authorizeOwner($tutoring_session);
        $data = $request->validate($this->rules());
        $data = $this->resolveSubject($data);

        if ($data['max_students'] < $tutoring_session->bookings()->count()) {
            return back()->withInput()->withErrors([
                'max_students' => 'Maximum cannot be lower than the students who already joined.',
            ]);
        }

        $tutoring_session->update($data);

        return redirect()->route('tutoring-sessions.show', $tutoring_session)
            ->with('success', 'Session updated!');
    }

    // DELETE
    public function destroy(TutoringSession $tutoring_session)
    {
        $this->authorizeOwner($tutoring_session);
        $tutoring_session->delete();

        return redirect()->route('tutoring-sessions.index')
            ->with('success', 'Session deleted.');
    }
}
