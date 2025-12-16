@php
    // $posts is a LengthAwarePaginator or Collection
    $isAdmin = $admin ?? false;
@endphp

@if($posts->isEmpty())
    <div class="text-gray-600">No posts found.</div>
@else
    <table class="w-full table-auto">
        <thead>
            <tr class="text-left text-sm text-gray-500 border-b">
                <th class="p-2">Title</th>
                <th class="p-2">Author</th>
                <th class="p-2">Created</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr class="border-t">
                <td class="p-2">
                    <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:underline">{{ $post->title }}</a>
                </td>
                <td class="p-2">{{ optional($post->author)->name ?? '—' }}</td>
                <td class="p-2">{{ $post->created_at->toDayDateTimeString() }}</td>
                <td class="p-2 flex gap-2">
                    <a href="{{ route('posts.show', $post) }}" class="rounded-md bg-blue-600 px-3 py-1 text-white text-sm">View</a>

                    @if($isAdmin)
                        <!-- Admin actions: edit/delete in admin namespace -->
                        <a href="{{ route('admin.posts.edit', $post) }}" class="rounded-md bg-yellow-500 px-3 py-1 text-white text-sm">Edit</a>

                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete post?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-md bg-red-600 px-3 py-1 text-white text-sm">Delete</button>
                        </form>
                    @else
                        <!-- For regular users: show edit/delete only if they own it -->
                        @can('update', $post)
                            <a href="{{ route('posts.edit', $post) }}" class="rounded-md bg-yellow-500 px-3 py-1 text-white text-sm">Edit</a>
                        @endcan

                        @can('delete', $post)
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete post?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-md bg-red-600 px-3 py-1 text-white text-sm">Delete</button>
                            </form>
                        @endcan
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif
