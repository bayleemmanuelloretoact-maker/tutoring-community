<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tutoring Sessions</h2>
            <a href="{{ route('tutoring-sessions.create') }}"
               class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                + Post a Session
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <form method="GET" class="mb-6 flex flex-wrap gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title..."
                       class="border-gray-300 rounded-md shadow-sm">
                <select name="subject_id" class="border-gray-300 rounded-md shadow-sm">
                    <option value="">All subjects</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected(request('subject_id') == $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
                <x-primary-button>Filter</x-primary-button>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse ($sessions as $session)
                    <div class="bg-white shadow-sm sm:rounded-lg p-5 border-t-4 border-plmun-600 hover:shadow-md transition">">
                        <span class="text-xs font-semibold text-indigo-600">{{ $session->subject->name }}</span>
                        <h3 class="text-lg font-bold text-gray-900 mt-1">{{ $session->title }}</h3>
                        <p class="text-sm text-gray-600 mt-1">Host: {{ $session->host->name }}</p>
                        <p class="text-sm text-gray-600">{{ $session->session_date->format('M d, Y') }},
                            {{ substr($session->start_time, 0, 5) }} to {{ substr($session->end_time, 0, 5) }}</p>
                        <p class="text-sm text-gray-600">Where: {{ $session->location }}</p>
                        <p class="text-sm text-gray-600 mt-2">
                            Joined: {{ $session->attendeeCount() }} / {{ $session->max_students }}
                        </p>

                        @if ($session->isConfirmed())
                            <span class="inline-block mt-2 text-xs px-2 py-1 bg-green-100 text-green-800 rounded">Confirmed</span>
                        @else
                            <span class="inline-block mt-2 text-xs px-2 py-1 bg-yellow-100 text-yellow-800 rounded">
                                Needs {{ $session->studentsNeeded() }} more student(s)
                            </span>
                        @endif
                        @if ($session->isFull())
                            <span class="inline-block mt-2 text-xs px-2 py-1 bg-red-100 text-red-800 rounded">Full</span>
                        @endif

                        <div class="mt-4">
                            <a href="{{ route('tutoring-sessions.show', $session) }}" class="text-sm text-indigo-600 underline">View details</a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600">No upcoming sessions yet. Be the first to post one!</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $sessions->links() }}</div>
        </div>
    </div>
</x-app-layout>