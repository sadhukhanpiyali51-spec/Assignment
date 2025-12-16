@extends('layouts.website')

@section('content')
    <h2 class="text-3xl font-bold mb-4">Latest Posts</h2>

    @if(request('q'))
        <p class="text-sm text-gray-600 mb-4">Search results for "<strong>{{ e(request('q')) }}</strong>"</p>
    @endif

    @if($posts->isEmpty())
        <div class="bg-white p-6 rounded shadow">
            <p class="text-gray-600">No posts found.</p>
        </div>
    @else
        <div class="space-y-6">
            @foreach($posts as $post)
                <article class="bg-white p-6 rounded shadow">
                    <h3 class="text-xl font-semibold">
                        <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:underline">
                            {{ $post->title }}
                        </a>
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        By <strong>{{ optional($post->author)->name }}</strong>
                        • {{ $post->created_at->diffForHumans() }}
                    </p>

                    <p class="mt-3 text-gray-700">
                        {{ \Illuminate\Support\Str::limit($post->content, 200) }}
                    </p>

                    <div class="mt-3 flex gap-2">
                        <a href="{{ route('posts.show', $post) }}" class="px-3 py-1 bg-blue-600 text-white rounded">Read more</a>

                        @can('update', $post)
                            <a href="{{ route('posts.edit', $post) }}" class="px-3 py-1 bg-yellow-500 text-white rounded">Edit</a>
                        @endcan

                        @can('delete', $post)
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Delete?')" class="px-3 py-1 bg-red-600 text-white rounded">Delete</button>
                            </form>
                        @endcan
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $posts->links() }}
        </div>
    @endif
@endsection
