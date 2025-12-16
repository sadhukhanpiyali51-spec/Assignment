<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin']);
    }

    /**
     * Display a listing of posts (optionally filter by user).
     */
    public function index(Request $request)
    {
        $query = Post::with('author')->latest();

        if ($request->filled('user')) {
            $query->where('user_id', $request->input('user'));
        }

        $posts = $query->paginate(20);
        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new post.
     */
    public function create()
    {
        return view('admin.posts.create');
    }

    /**
     * Store a newly created post in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published' => 'nullable',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $post = Post::create([
            'title' => $data['title'],
            'content' => $data['content'],
            'user_id' => $data['user_id'] ?? auth()->id(),
            'published_at' => isset($data['published']) ? now() : null,
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Post created.');
    }

    /**
     * Display the specified post.
     */
    public function show(Post $post)
    {
        $post->load(['author','comments.user']);
        return view('admin.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified post.
     */
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    /**
     * Update the specified post in storage.
     */
    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published' => 'nullable',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $post->update([
            'title' => $data['title'],
            'content' => $data['content'],
            'user_id' => $data['user_id'] ?? $post->user_id,
            'published_at' => isset($data['published']) ? now() : null,
        ]);

        return redirect()->route('admin.posts.index')->with('success','Post updated.');
    }

    /**
     * Soft delete the specified post.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return back()->with('success','Deleted');
    }

    /**
     * Show trashed (soft-deleted) posts.
     */
    public function trashed()
    {
        $posts = Post::onlyTrashed()->with('author')->latest()->paginate(20);
        return view('admin.posts.trashed', compact('posts'));
    }

    /**
     * Restore a trashed post.
     */
    public function restore($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();
        return redirect()->route('admin.posts.index')->with('success','Post restored.');
    }

    /**
     * Permanently delete a trashed post.
     */
    public function forceDelete($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->forceDelete();
        return redirect()->route('admin.posts.index')->with('success','Post permanently deleted.');
    }
}