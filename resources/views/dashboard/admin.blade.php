<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Admin Dashboard') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Stat cards -->
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 mb-6">
                <a href="{{ route('admin.users.index') }}" class="block">
                    <div class="bg-white dark:bg-gray-800 border rounded-lg p-5 shadow-sm hover:shadow-md transition">
                        <div class="text-sm text-gray-500">Users</div>
                        <div class="mt-2 text-2xl font-bold">{{ number_format($userCount) }}</div>
                        <div class="text-xs text-gray-500 mt-1">Total users</div>
                    </div>
                </a>

                <a href="{{ route('admin.posts.index') }}" class="block">
                    <div class="bg-white dark:bg-gray-800 border rounded-lg p-5 shadow-sm hover:shadow-md transition">
                        <div class="text-sm text-gray-500">Posts</div>
                        <div class="mt-2 text-2xl font-bold">{{ number_format($postCount) }}</div>
                        <div class="text-xs text-gray-500 mt-1">All posts</div>
                    </div>
                </a>

                <a href="{{ route('admin.comments.index') ?? route('admin.posts.index') }}" class="block">
                    <div class="bg-white dark:bg-gray-800 border rounded-lg p-5 shadow-sm hover:shadow-md transition">
                        <div class="text-sm text-gray-500">Comments</div>
                        <div class="mt-2 text-2xl font-bold">{{ number_format($commentCount) }}</div>
                        <div class="text-xs text-gray-500 mt-1">Total comments</div>
                    </div>
                </a>

                <div class="bg-white dark:bg-gray-800 border rounded-lg p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm text-gray-500">Published</div>
                            <div class="mt-2 text-2xl font-bold">{{ number_format($publishedCount) }}</div>
                            <div class="text-xs text-gray-500 mt-1">Visible posts</div>
                        </div>

                        <div class="text-right">
                            <div class="text-sm text-gray-500">Drafts</div>
                            <div class="mt-2 text-2xl font-bold text-amber-600">{{ number_format($draftCount) }}</div>
                            <div class="text-xs text-gray-500 mt-1">Not published</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Overview & Actions -->
            <div class="mb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h3 class="text-lg font-medium">Overview</h3>
                    <p class="text-sm text-gray-600">Manage users, posts and site settings.</p>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('admin.users.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-sm">Manage Users</a>
                    <a href="{{ route('admin.posts.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-sm">Manage Posts</a>
                    <a href="{{ route('admin.posts.trashed') }}" class="rounded-md bg-red-200 px-4 py-2 text-sm">Trashed Posts</a>
                </div>
            </div>

            <!-- Latest posts table -->
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Latest posts</h3>

                <div class="overflow-x-auto">
                    <table class="w-full table-auto">
                        <thead>
                            <tr class="text-left text-sm text-gray-500">
                                <th class="p-2">Title</th>
                                <th class="p-2">Author</th>
                                <th class="p-2">Status</th>
                                <th class="p-2">Created</th>
                                <th class="p-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($posts as $post)
                                <tr class="border-t">
                                    <td class="p-2">
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-blue-600 hover:underline">
                                            {{ \Illuminate\Support\Str::limit($post->title, 80) }}
                                        </a>
                                    </td>
                                    <td class="p-2">{{ optional($post->author)->name ?? '—' }}</td>
                                    <td class="p-2">
                                        @include('components.post-badge', ['published' => (bool) $post->published_at])
                                    </td>
                                    <td class="p-2">{{ $post->created_at->diffForHumans() }}</td>
                                    <td class="p-2 flex gap-2">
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
                </div>

                <div class="mt-6">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>