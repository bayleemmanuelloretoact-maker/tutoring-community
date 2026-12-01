<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TutoringSession;

class BookingController extends Controller
{
    public function store(TutoringSession $tutoring_session)
    {
        $user = auth()->user();

        if ($tutoring_session->user_id === $user->id) {
            return back()->with('error', "You can't join your own session.");
        }

        if ($tutoring_session->session_date->lt(today())) {
            return back()->with('error', 'This session has already passed.');
        }

        if ($tutoring_session->bookings()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'You already joined this session.');
        }

        if ($tutoring_session->isFull()) {
            return back()->with('error', 'This session is full.');
        }

        Booking::create([
            'tutoring_session_id' => $tutoring_session->id,
            'user_id'             => $user->id,
        ]);

        return back()->with('success', 'You joined this session!');
    }

    public function destroy(TutoringSession $tutoring_session)
    {
        $tutoring_session->bookings()->where('user_id', auth()->id())->delete();

        return back()->with('success', 'You left the session.');
    }
}