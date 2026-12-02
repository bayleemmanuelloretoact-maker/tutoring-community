<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Community Post</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            {{-- The post --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <span class="text-xs font-semibold px-2 py-1 bg-indigo-100 text-indigo-700 rounded">{{ $post->category }}</span>
                <h3 class="text-2xl font-bold text-gray-900 mt-2">{{ $post->title }}</h3>
                <p class="text-xs text-gray-500 mt-1">
                    By {{ $post->user->name }} ({{ $post->user->course }})
                    &middot; {{ $post->created_at->format('M d, Y g:i A') }}
                </p>
            
               @if ($post->image)
    <div x-data="{ open: false }">
        {{-- Thumbnail --}}
        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
             @click="open = true"
             class="mt-4 w-full max-h-96 object-contain rounded-md border bg-gray-50 cursor-zoom-in">

        {{-- Pop-up --}}
        <div x-show="open" x-cloak x-transition.opacity
             @keydown.escape.window="open = false"
             @click="open = false"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4">
            <button type="button" @click="open = false"
                    class="absolute top-4 right-4 text-white text-3xl leading-none" aria-label="Close">&times;</button>
            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                 @click.stop
                 class="max-w-full max-h-full object-contain rounded-md shadow-2xl">
        </div>
    </div>
@endif

                <div class="mt-4 text-gray-800 whitespace-pre-line">{{ $post->body }}</div>

                @if (auth()->id() === $post->user_id || auth()->user()->role === 'admin')
                    <div class="mt-5 flex gap-3">
                        <a href="{{ route('posts.edit', $post) }}"
                           class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">Edit</a>
                        <form method="POST" action="{{ route('posts.destroy', $post) }}"
                              onsubmit="return confirm('Delete this post and its comments?')">
                            @csrf @method('DELETE')
                            <button class="px-4 py-2 bg-red-600 text-white text-sm rounded-md">Delete</button>
                        </form>
                    </div>
                @endif
            </div>

            {{-- Comments --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mt-4">
                <h4 class="font-semibold text-gray-800">Comments ({{ $post->comments->count() }})</h4>

                <form method="POST" action="{{ route('posts.comments.store', $post) }}" class="mt-3">
                    @csrf
                    <textarea name="body" rows="3" required placeholder="Write a comment..."
                              class="block w-full border-gray-300 rounded-md shadow-sm">{{ old('body') }}</textarea>
                    <x-input-error :messages="$errors->get('body')" class="mt-2" />
                    <x-primary-button class="mt-2">Add Comment</x-primary-button>
                </form>

                <div class="mt-5 space-y-4">
                    @forelse ($post->comments as $comment)
                        <div class="border-t pt-3">
                            <p class="text-sm text-gray-800 whitespace-pre-line">{{ $comment->body }}</p>
                            <div class="flex items-center justify-between mt-1">
                                <span class="text-xs text-gray-500">
                                    {{ $comment->user->name }} &middot; {{ $comment->created_at->diffForHumans() }}
                                </span>
                                @if (auth()->id() === $comment->user_id || auth()->user()->role === 'admin')
                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}"
                                          onsubmit="return confirm('Delete this comment?')">
                                        @csrf @method('DELETE')
                                        <button class="text-xs text-red-600 underline">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No comments yet. Be the first!</p>
                    @endforelse
                </div>
            </div>

            <a href="{{ route('posts.index') }}" class="inline-block mt-4 text-sm text-gray-600 underline">Back to community</a>
        </div>
    </div>
</x-app-layout>