<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $session->title }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm font-semibold text-indigo-600">{{ $session->subject->name }}</p>
                <p class="mt-2 text-gray-700">{{ $session->description ?: 'No description.' }}</p>

                <dl class="mt-4 text-sm text-gray-700 space-y-1">
                    <div><strong>Host:</strong> {{ $session->host->name }}</div>
                    <div><strong>Date:</strong> {{ $session->session_date->format('F d, Y') }}</div>
                    <div><strong>Time:</strong> {{ substr($session->start_time, 0, 5) }} to {{ substr($session->end_time, 0, 5) }}</div>
                    <div><strong>Room / Location:</strong> {{ $session->location }}</div>
                    <div><strong>Students:</strong> {{ $session->attendeeCount() }} joined
                        (min {{ $session->min_students }}, max {{ $session->max_students }})</div>
                </dl>

                <div class="mt-3">
                    @if ($session->isConfirmed())
                        <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded">Confirmed</span>
                    @else
                        <span class="text-xs px-2 py-1 bg-yellow-100 text-yellow-800 rounded">
                            Needs {{ $session->studentsNeeded() }} more student(s) to be confirmed
                        </span>
                    @endif
                </div>

                {{-- Join / Leave --}}
                @if (auth()->id() !== $session->user_id)
                    <div class="mt-5">
                        @if ($session->bookings->contains('user_id', auth()->id()))
                            <form method="POST" action="{{ route('tutoring-sessions.leave', $session) }}">
                                @csrf @method('DELETE')
                                <button class="px-4 py-2 bg-red-600 text-white text-sm rounded-md">Leave Session</button>
                            </form>
                        @elseif ($session->isFull())
                            <p class="text-sm text-red-600">This session is full.</p>
                        @else
                            <form method="POST" action="{{ route('tutoring-sessions.join', $session) }}">
                                @csrf
                                <button class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md">Join Session</button>
                            </form>
                        @endif
                    </div>
                @endif

                {{-- Host / admin actions --}}
                @if (auth()->id() === $session->user_id || auth()->user()->role === 'admin')
                    <div class="mt-5 flex gap-3">
                        <a href="{{ route('tutoring-sessions.edit', $session) }}"
                           class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">Edit</a>
                        <form method="POST" action="{{ route('tutoring-sessions.destroy', $session) }}"
                              onsubmit="return confirm('Delete this session?')">
                            @csrf @method('DELETE')
                            <button class="px-4 py-2 bg-red-600 text-white text-sm rounded-md">Delete</button>
                        </form>
                    </div>
                @endif
            </div>

            {{-- Attendee list --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mt-4">
                <h3 class="font-semibold text-gray-800">Students who joined</h3>
                <ul class="mt-2 text-sm text-gray-700 list-disc ml-5">
                    @forelse ($session->bookings as $booking)
                        <li>{{ $booking->user->name }} ({{ $booking->user->course }})</li>
                    @empty
                        <li class="list-none -ml-5 text-gray-500">No one has joined yet.</li>
                    @endforelse
                </ul>
            </div>

            <a href="{{ route('tutoring-sessions.index') }}" class="inline-block mt-4 text-sm text-gray-600 underline">Back to sessions</a>
        </div>
    </div>
</x-app-layout>