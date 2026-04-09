<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $sort   = $request->query('sort', 'latest');

        $posts = Post::published()
            ->search($search)
            ->withCount('comments')
            ->when($sort === 'popular',  fn($q) => $q->orderByDesc('likes'))
            ->when($sort === 'comments', fn($q) => $q->orderByDesc('comments_count'))
            ->when($sort !== 'popular' && $sort !== 'comments', fn($q) => $q->latest())
            ->paginate(9)
            ->withQueryString();

        return view('posts.index', compact('posts', 'search', 'sort'));
    }

    public function show(string $slug): View
    {
        $post = Post::published()
            ->where('slug', $slug)
            ->with(['comments'])
            ->withCount('comments')
            ->firstOrFail();

        $post->increment('views');

        return view('posts.show', compact('post'));
    }

    public function storeComment(Request $request, string $slug): RedirectResponse
    {
        $post = Post::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $validated = $request->validate([
            'author_name' => 'nullable|string|max:100',
            'body'        => 'required|string|max:2000',
        ]);

        $post->comments()->create([
            'author_name' => $validated['author_name'] ?? 'Anonymous',
            'body'        => $validated['body'],
        ]);

        return redirect()
            ->route('posts.show', $post->slug)
            ->with('success', 'Komentarz dodany!');
    }

    public function like(string $slug): RedirectResponse
    {
        $post = Post::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $post->increment('likes');

        return back()->with('success', 'Polubiono post!');
    }
}