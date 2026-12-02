<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    private function rules(): array
    {
        return [
            'category' => ['required', 'in:' . implode(',', Post::CATEGORIES)],
            'title'    => ['required', 'string', 'max:150'],
            'body'     => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function authorizeOwner(Post $post): void
    {
        abort_unless(
            auth()->id() === $post->user_id || auth()->user()->role === 'admin',
            403
        );
    }

    // READ: list with search and category filter
    public function index(Request $request)
    {
        $posts = Post::with('user')
            ->withCount('comments')
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->when($request->search, function ($q, $s) {
                $q->where(function ($q) use ($s) {
                    $q->where('title', 'like', "%{$s}%")
                      ->orWhere('body', 'like', "%{$s}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('posts.index', [
            'posts'      => $posts,
            'categories' => Post::CATEGORIES,
        ]);
    }

    // CREATE (form)
    public function create()
    {
        return view('posts.create', ['categories' => Post::CATEGORIES]);
    }

    // CREATE (save)
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
         $data['image'] = $request->file('image')->store('posts', 'public');
}
        $post = Post::create($data);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post published!');
    }

    // READ (one post with comments)
    public function show(Post $post)
    {
        $post->load(['user', 'comments.user']);

        return view('posts.show', compact('post'));
    }

    // UPDATE (form)
    public function edit(Post $post)
    {
        $this->authorizeOwner($post);

        return view('posts.edit', [
            'post'       => $post,
            'categories' => Post::CATEGORIES,
        ]);
    }

    // UPDATE (save)
    public function update(Request $request, Post $post)
    {
        $this->authorizeOwner($post);
        $data = $request->validate($this->rules());

if ($request->hasFile('image')) {
    if ($post->image) {
        Storage::disk('public')->delete($post->image);
    }
    $data['image'] = $request->file('image')->store('posts', 'public');
} elseif ($request->boolean('remove_image') && $post->image) {
    Storage::disk('public')->delete($post->image);
    $data['image'] = null;
} else {
    unset($data['image']);
}

$post->update($data);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post updated!');
    }

    // DELETE
    public function destroy(Post $post)
    {
        $this->authorizeOwner($post);

if ($post->image) {
    Storage::disk('public')->delete($post->image);
}

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted.');
    }
}
