<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PostController extends Controller
{
    public function __construct()
    {
        // Guests can see index/show; auth required for create/store/edit/update/destroy
        $this->middleware('auth')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $page = $request->get('page', 1);
        $cacheKey = "posts.index.page.{$page}.q." . md5($request->get('q',''));

        $posts = Cache::remember($cacheKey, 60, function () use ($request) {
            $query = Post::whereNotNull('published_at')->with('author')->latest();

            if ($q = $request->get('q')) {
                $query->where(function ($qbuilder) use ($q) {
                    $qbuilder->where('title', 'like', '%' . $q . '%')
                            ->orWhere('content', 'like', '%' . $q . '%');
                });
            }

            return $query->paginate(10)->withQueryString();
        });

        // small list for sidebar (recent posts)
        $recentPosts = Cache::remember('posts.recent.5', 60, function () {
            return Post::latest()->take(5)->get();
        });

        return view('posts.index', compact('posts', 'recentPosts'));
    }

    public function show(Post $post)
    {
        $post->load(['author', 'comments.user']);

        // related posts (same author) excluding current
        $relatedPosts = Post::where('user_id', $post->user_id)
                            ->where('id', '!=', $post->id)
                            ->latest()
                            ->take(5)
                            ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }

    public function create()
    {
        $this->authorize('create', Post::class);
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Post::class);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published' => 'nullable',
        ]);

        $data['user_id'] = auth()->id();

        // Save published or draft
        $data['published_at'] = $request->filled('published') ? now() : null;

        $post = Post::create($data);

        return redirect()
            ->route('posts.show', $post)
            ->with('success', $data['published_at'] ? 'Post published!' : 'Draft saved.');
    }


    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

   public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published' => 'nullable',
            'draft' => 'nullable',
        ]);

        // Publish
        if ($request->filled('published')) {
            $data['published_at'] = now();
        }

        // Mark as Draft
        if ($request->filled('draft')) {
            $data['published_at'] = null;
        }

        $post->update($data);

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete(); // soft delete
        Cache::forget('posts.index.page.1');

        return redirect()->route('posts.index')->with('success', 'Post deleted.');
    }

    /**
     * Optional: user's own posts page
     */
    public function myPosts()
    {
        $posts = Post::with('author')
                     ->where('user_id', auth()->id())
                     ->latest()
                     ->paginate(10);

        return view('posts.mine', compact('posts'));
    }
}
