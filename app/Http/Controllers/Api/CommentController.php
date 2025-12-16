<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;
use App\Http\Requests\Api\CommentRequest;
use App\Http\Resources\CommentResource;

class CommentController extends Controller
{
    public function store(CommentRequest $request, Post $post)
    {
        if (is_null($post->published_at) || $post->published_at > now()) {
            return response()->json(['message'=>'Cannot comment on unpublished post'],403);
        }
        $comment = $post->comments()->create(['user_id'=>$request->user()->id,'body'=>$request->validated('body')]);
        return (new CommentResource($comment))->response()->setStatusCode(201);
    }

    public function update(CommentRequest $request, Comment $comment)
    {
        $this->authorize('update',$comment);
        $comment->update(['body'=>$request->validated('body')]);
        return new CommentResource($comment);
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete',$comment);
        $comment->delete();
        return response()->json(['message'=>'Comment deleted']);
    }
}