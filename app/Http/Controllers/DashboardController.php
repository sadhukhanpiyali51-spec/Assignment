<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;

class DashboardController extends Controller
{
    public function __construct()
    {
        // require login
        $this->middleware('auth');
    }

    /**
     * Show dashboard based on role.
     * - admin: show all posts + admin shortcuts + stats
     * - user: show only user's published posts + drafts section
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            // ADMIN: show ALL posts (published + drafts) + counts
            $posts = Post::with('author')->latest()->paginate(15);

            $userCount = User::count();
            $postCount = Post::count();
            $commentCount = Comment::count();
            $publishedCount = Post::whereNotNull('published_at')->count();
            $draftCount = Post::whereNull('published_at')->count();

            return view('dashboard.admin', compact(
                'posts',
                'userCount',
                'postCount',
                'commentCount',
                'publishedCount',
                'draftCount'
            ));
        }

        // USER: show ONLY user's OWN published posts
        $publishedPosts = Post::where('user_id', $user->id)
                              ->whereNotNull('published_at')
                              ->with('author')
                              ->latest()
                              ->paginate(15);

        // Also provide drafts for this user (not public)
        $drafts = Post::where('user_id', $user->id)
                      ->whereNull('published_at')
                      ->latest()
                      ->get();

        // user's comment count
        $commentCount = Comment::where('user_id', $user->id)->count();

        return view('dashboard.user', [
            'posts' => $publishedPosts,
            'drafts' => $drafts,
            'commentCount' => $commentCount,
        ]);
    }
}
