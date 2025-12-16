<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * List all comments (admin only).
     */
    public function index(Request $request)
    {
        $query = Comment::with(['user', 'post'])->latest();

        // Optional search
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where('body', 'LIKE', "%$q%");
        }

        $comments = $query->paginate(20);

        return view('admin.comments.index', compact('comments'));
    }

    /**
     * Delete a comment.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Comment deleted successfully.');
    }
}
