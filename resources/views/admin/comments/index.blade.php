<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Manage Comments</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded bg-green-100 p-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4 flex justify-between items-center">
                <h3 class="text-lg font-semibold">All Comments</h3>

                <form method="GET" class="flex gap-2">
                    <input type="text" name="search" placeholder="Search comments..."
                           value="{{ request('search') }}"
                           class="border rounded p-2 w-64">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded">Search</button>
                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="text-left text-sm text-gray-500">
                            <th class="p-2 w-2/5">Comment</th>
                            <th class="p-2">User</th>
                            <th class="p-2">Post</th>
                            <th class="p-2">Created</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($comments as $comment)
                            <tr class="border-t">
                                <td class="p-2">{{ \Illuminate\Support\Str::limit($comment->body, 60) }}</td>

                                <td class="p-2">
                                    {{ $comment->user->name ?? 'Unknown' }}<br>
                                    <span class="text-xs text-gray-500">{{ $comment->user->email ?? '' }}</span>
                                </td>

                                <td class="p-2">
                                    <a href="{{ route('posts.show', $comment->post) }}"
                                       class="text-blue-600 hover:underline">
                                        {{ \Illuminate\Support\Str::limit($comment->post->title, 40) }}
                                    </a>
                                </td>

                                <td class="p-2">
                                    {{ $comment->created_at->diffForHumans() }}
                                </td>

                                <td class="p-2">
                                    <form action="{{ route('admin.comments.destroy', $comment) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this comment?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

                <div class="mt-4">
                    {{ $comments->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>