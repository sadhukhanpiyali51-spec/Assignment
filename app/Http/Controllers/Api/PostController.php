<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Requests\Api\PostRequest;
use App\Http\Resources\PostResource;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $per = (int)$request->get('per_page', 10);
        $q = $request->get('q');
        $query = Post::with('author')->whereNotNull('published_at')->where('published_at','<=',now())->latest();
        if ($q) $query->where(fn($b)=>$b->where('title','like',"%$q%")->orWhere('content','like',"%$q%"));
        return PostResource::collection($query->paginate($per))->response();
    }

    public function show(Post $post)
    {
        $post->load(['author','comments.user']);
        $user = auth('sanctum')->user();
        if (is_null($post->published_at) || $post->published_at > now()) {
            if (!$user || (!$user->hasRole('admin') && $user->id !== $post->user_id)) {
                return response()->json(['message'=>'Not found'],404);
            }
        }
        return new PostResource($post);
    }

    public function store(PostRequest $request)
    {
        $data = $request->validated();
        $data['user_id']=$request->user()->id;
        $data['published_at']=$request->filled('published') ? now() : null;
        $post = Post::create($data);
        return (new PostResource($post))->response()->setStatusCode(201);
    }

    public function update(PostRequest $request, Post $post)
    {
        $this->authorize('update',$post);
        $data = $request->validated();
        if ($request->filled('published')) $data['published_at']=now();
        if ($request->filled('draft')) $data['published_at']=null;
        $post->update($data);
        return new PostResource($post);
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete',$post);
        $post->delete();
        return response()->json(['message'=>'Deleted']);
    }

    public function myPosts(Request $request)
    {
        $posts = $request->user()->posts()->with('author')->latest()->paginate(10);
        return PostResource::collection($posts)->response();
    }
}