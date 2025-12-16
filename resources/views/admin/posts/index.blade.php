<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Manage Posts</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <div><strong>Total posts:</strong> {{ $posts->total() }}</div>
                    <div>
                        <a href="{{ route('admin.posts.trashed') }}" class="rounded-md bg-gray-200 px-3 py-1 text-sm">View Trash</a>
                    </div>
                </div>

                <table class="w-full table-auto">
                    <thead>
                        <tr class="text-left text-sm text-gray-500">
                            <th class="p-2">Title</th>
                            <th class="p-2">Author</th>
                            <th class="p-2">Published</th>
                            <th class="p-2">Deleted</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($posts as $post)
                        <tr class="border-t">
                            <td class="p-2">{{ $post->title }}</td>
                            <td class="p-2">{{ optional($post->author)->name ?? '—' }}</td>
                            <td class="p-2">{{ $post->published_at ? $post->published_at->toDateString() : 'No' }}</td>
                            <td class="p-2">{{ $post->deleted_at ? $post->deleted_at->toDayDateTimeString() : '—' }}</td>
                            <td class="p-2 flex gap-2">
                                <a href="{{ route('posts.show', $post) }}" class="rounded-md bg-blue-600 px-3 py-1 text-white text-sm">View</a>
                                <a href="{{ route('admin.posts.edit', $post) }}" class="rounded-md bg-yellow-500 px-3 py-1 text-white text-sm">Edit</a>

                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete post?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md bg-red-600 px-3 py-1 text-white text-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
