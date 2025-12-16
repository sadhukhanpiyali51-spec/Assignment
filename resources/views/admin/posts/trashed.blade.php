{{-- resources/views/admin/posts/trashed.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Trashed Posts</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Trashed posts</h3>

                @if($posts->isEmpty())
                    <div class="text-gray-500">No trashed posts.</div>
                @else
                    <table class="w-full table-auto">
                        <thead>
                            <tr class="text-left text-sm text-gray-500">
                                <th class="p-2">Title</th>
                                <th class="p-2">Author</th>
                                <th class="p-2">Deleted At</th>
                                <th class="p-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($posts as $post)
                                <tr class="border-t">
                                    <td class="p-2">{{ $post->title }}</td>
                                    <td class="p-2">{{ optional($post->author)->name }}</td>
                                    <td class="p-2">{{ $post->deleted_at?->toDayDateTimeString() }}</td>
                                    <td class="p-2 flex gap-2">
                                        <form method="POST" action="{{ route('admin.posts.restore', $post->id) }}">
                                            @csrf
                                            <button class="rounded-md bg-green-600 px-3 py-1 text-white text-sm">Restore</button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.posts.forceDelete', $post->id) }}" onsubmit="return confirm('Permanently delete?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-md bg-red-600 px-3 py-1 text-white text-sm">Delete Permanently</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>