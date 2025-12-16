@extends('layouts.website')

@section('content')
<div class="max-w-3xl mx-auto">

    <!-- Post Title -->
    <h1 class="text-4xl font-bold mb-3">{{ $post->title }}</h1>

    <!-- Meta -->
    <p class="text-gray-600 text-sm mb-6">
        By <strong>{{ optional($post->author)->name }}</strong>
        • {{ $post->created_at->format('F j, Y') }}
        • {{ $post->created_at->diffForHumans() }}
    </p>

    <!-- Content -->
    <div class="prose prose-lg max-w-none text-gray-800 leading-relaxed mb-8">
        {!! nl2br(e($post->content)) !!}
    </div>

    <!-- Admin / Owner actions -->
    <div class="mb-10 flex gap-3">
        @can('update', $post)
            <a href="{{ route('posts.edit', $post) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">Edit Post</a>
        @endcan

        @can('delete', $post)
            <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                @csrf @method('DELETE')
                <button class="px-4 py-2 bg-red-600 text-white rounded">Delete Post</button>
            </form>
        @endcan
    </div>

    <!-- Related posts (same author) -->
    @if(isset($relatedPosts) && $relatedPosts->isNotEmpty())
        <section class="mb-10 bg-white p-4 rounded shadow">
            <h3 class="font-semibold mb-3">More from {{ optional($post->author)->name }}</h3>
            <ul class="space-y-2">
                @foreach($relatedPosts as $rp)
                    <li>
                        <a href="{{ route('posts.show', $rp) }}" class="text-blue-600 hover:underline">
                            {{ \Illuminate\Support\Str::limit($rp->title, 80) }}
                        </a>
                        <div class="text-xs text-gray-500">{{ $rp->created_at->diffForHumans() }}</div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <!-- Comments (unchanged) -->
    <hr class="my-10">
    <h2 class="text-2xl font-semibold mb-4">Comments ({{ $post->comments->count() }})</h2>

    @forelse($post->comments as $comment)
        <div class="mb-6 border-b pb-4">
            <p class="text-sm text-gray-700 mb-1">
                <strong>{{ $comment->user->name }}</strong>
                <span class="text-gray-500">• {{ $comment->created_at->diffForHumans() }}</span>
            </p>
            <p class="text-gray-800">{{ $comment->body }}</p>

            <div class="mt-2 flex gap-2">
                @can('update', $comment)
                    <a href="{{ route('comments.edit', $comment) }}" class="text-yellow-600 hover:underline text-sm">Edit</a>
                @endcan

                @can('delete', $comment)
                    <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Delete comment?')" class="inline">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline text-sm">Delete</button>
                    </form>
                @endcan
            </div>
        </div>
    @empty
        <p class="text-gray-500">No comments yet.</p>
    @endforelse

    @auth
        <div class="mt-10 p-6 bg-white shadow rounded">
            <form action="{{ route('posts.comments.store', $post) }}" method="POST">
                @csrf
                <label class="block">
                    <span class="text-sm font-medium">Add Comment</span>
                    <textarea name="body" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required></textarea>
                </label>
                <div class="mt-3">
                    <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white">Submit</button>
                </div>
            </form>
        </div>
    @else
        <p class="text-gray-600 mt-8">
            <a href="{{ route('login') }}" class="text-blue-600 underline">Log in</a> to comment.
        </p>
    @endauth

</div>
@endsection
