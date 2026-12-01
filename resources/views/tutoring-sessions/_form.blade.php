@php $s = $session ?? null; @endphp

<div>
    <x-input-label for="subject_name" value="Subject (pick one or type your own, e.g. Math)" />
    <x-text-input id="subject_name" name="subject_name" type="text" list="subject-list"
        class="block mt-1 w-full" autocomplete="off"
        :value="old('subject_name', $s?->subject?->name)" required />
    <datalist id="subject-list">
        @foreach ($subjects as $subject)
            <option value="{{ $subject->name }}">
        @endforeach
    </datalist>
    <x-input-error :messages="$errors->get('subject_name')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="title" value="Title (e.g. Algebra Review)" />
    <x-text-input id="title" name="title" type="text" class="block mt-1 w-full" :value="old('title', $s?->title)" required />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="description" value="Description (optional)" />
    <textarea id="description" name="description" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $s?->description) }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div>
        <x-input-label for="session_date" value="Date" />
        <x-text-input id="session_date" name="session_date" type="date" class="block mt-1 w-full"
            :value="old('session_date', $s?->session_date?->format('Y-m-d'))" required />
        <x-input-error :messages="$errors->get('session_date')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="start_time" value="Start time" />
        <x-text-input id="start_time" name="start_time" type="time" class="block mt-1 w-full"
            :value="old('start_time', $s ? substr($s->start_time, 0, 5) : '')" required />
        <x-input-error :messages="$errors->get('start_time')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="end_time" value="End time" />
        <x-text-input id="end_time" name="end_time" type="time" class="block mt-1 w-full"
            :value="old('end_time', $s ? substr($s->end_time, 0, 5) : '')" required />
        <x-input-error :messages="$errors->get('end_time')" class="mt-2" />
    </div>
</div>

<div class="mt-4">
    <x-input-label for="location" value="Room / Location (e.g. Room 301, Library)" />
    <x-text-input id="location" name="location" type="text" class="block mt-1 w-full" :value="old('location', $s?->location)" required />
    <x-input-error :messages="$errors->get('location')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="max_students" value="Maximum students (minimum is 3)" />
    <x-text-input id="max_students" name="max_students" type="number" min="3" max="100" class="block mt-1 w-full"
        :value="old('max_students', $s?->max_students ?? 5)" required />
    <p class="text-sm text-gray-500 mt-1">A session needs at least 3 students to be confirmed.</p>
    <x-input-error :messages="$errors->get('max_students')" class="mt-2" />
</div>