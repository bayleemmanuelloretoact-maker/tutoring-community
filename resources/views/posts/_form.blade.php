@php $p = $post ?? null; @endphp

<div>
    <x-input-label for="category" value="Category" />
    <select id="category" name="category" required class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
        <option value="">-- Choose a category --</option>
        @foreach ($categories as $category)
            <option value="{{ $category }}" @selected(old('category', $p?->category) === $category)>{{ $category }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('category')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="title" value="Title" />
    <x-text-input id="title" name="title" type="text" class="block mt-1 w-full" :value="old('title', $p?->title)" required />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="body" value="What do you want to share or ask?" />
    <textarea id="body" name="body" rows="7" required class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('body', $p?->body) }}</textarea>
    <x-input-error :messages="$errors->get('body')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="image" value="Photo (optional, max 2 MB: JPG, PNG, WEBP)" />

    @if ($p?->image)
        <img src="{{ asset('storage/' . $p->image) }}" alt="Current photo" class="mt-2 h-32 rounded-md border">
        <label class="mt-2 flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300">
            Remove current photo
        </label>
        <p class="text-xs text-gray-500 mt-1">Choose a new file below to replace it.</p>
    @endif

    <input id="image" name="image" type="file" accept="image/*"
           class="block mt-2 w-full text-sm text-gray-700 border border-gray-300 rounded-md">
    <x-input-error :messages="$errors->get('image')" class="mt-2" />
</div>