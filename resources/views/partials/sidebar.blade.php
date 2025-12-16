<div class="bg-white p-4 rounded shadow">
    <h3 class="font-semibold mb-3">Search</h3>
    <form action="{{ route('posts.index') }}" method="GET" class="flex gap-2">
        <input name="q" value="{{ request('q') }}" type="search" placeholder="Search posts..." class="w-full px-3 py-2 border rounded" />
        <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded">Go</button>
    </form>
</div>

<div class="bg-white p-4 rounded shadow">
    <h3 class="font-semibold mb-3">Recent Posts</h3>
    <ul class="space-y-2 text-sm">
        @forelse($recentPosts ?? \App\Models\Post::latest()->take(5)->get() as $r)
            <li>
                <a href="{{ route('posts.show', $r) }}" class="text-blue-600 hover:underline">
                    {{ \Illuminate\Support\Str::limit($r->title, 60) }}
                </a>
                <div class="text-xs text-gray-500">{{ $r->created_at->diffForHumans() }}</div>
            </li>
        @empty
            <li class="text-gray-500">No recent posts</li>
        @endforelse
    </ul>
</div>

<div class="bg-white p-4 rounded shadow">
    <h3 class="font-semibold mb-3">Categories</h3>
    <p class="text-sm text-gray-600">Add categories or tags and link them here.</p>
</div>
