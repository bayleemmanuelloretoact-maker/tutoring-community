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