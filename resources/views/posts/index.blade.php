<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Student Community</h2>
            <a href="{{ route('posts.create') }}"
               class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                + New Post
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <form method="GET" class="mb-6 flex flex-wrap gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts..."
                       class="border-gray-300 rounded-md shadow-sm">
                <select name="category" class="border-gray-300 rounded-md shadow-sm">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                <x-primary-button>Filter</x-primary-button>
            </form>

            <div class="space-y-4">
                @forelse ($posts as $post)
                    <div class="bg-white shadow-sm sm:rounded-lg p-5 border-t-4 border-plmun-600 hover:shadow-md transition">
                        <span class="text-xs font-semibold px-2 py-1 bg-indigo-100 text-indigo-700 rounded">{{ $post->category }}</span>
                        <h3 class="text-lg font-bold text-gray-900 mt-2">
                            <a href="{{ route('posts.show', $post) }}" class="hover:underline">{{ $post->title }}</a>
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">{{ \Illuminate\Support\Str::limit($post->body, 160) }}</p>

                       @if ($post->image)
    <div x-data="{ open: false }">
        <img src="{{ asset('storage/' . $post->image) }}" alt=""
             @click="open = true"
             class="mt-3 w-full max-h-96 rounded-md object-contain bg-gray-50 border cursor-zoom-in">

        <div x-show="open" x-cloak x-transition.opacity
             @keydown.escape.window="open = false"
             @click="open = false"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4">
            <button type="button" @click="open = false"
                    class="absolute top-4 right-4 text-white text-3xl leading-none" aria-label="Close">&times;</button>
            <img src="{{ asset('storage/' . $post->image) }}" alt=""
                 @click.stop
                 class="max-w-full max-h-full object-contain rounded-md shadow-2xl">
        </div>
    </div>
@endif

                        <p class="text-xs text-gray-500 mt-3">
                            By {{ $post->user->name }} ({{ $post->user->course }})
                            &middot; {{ $post->created_at->diffForHumans() }}
                            &middot; {{ $post->comments_count }} comment(s)
                        </p>
                    </div>
                @empty
                    <p class="text-gray-600">No posts yet. Start the conversation!</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $posts->links() }}</div>
        </div>
    </div>
</x-app-layout>