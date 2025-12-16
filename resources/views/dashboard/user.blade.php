<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Your Dashboard') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-4 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-medium">Welcome back, {{ auth()->user()->name }}</h3>
                    <p class="text-sm text-gray-600">Manage your posts and profile from here.</p>
                </div>

                <div>
                    <a href="{{ route('posts.create') }}" class="rounded-md bg-green-600 px-4 py-2 text-white text-sm">Create New Post</a>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Your published posts</h3>

                @if($posts->isEmpty())
                    <p class="text-gray-500">You have no published posts yet.</p>
                @else
                    <div class="space-y-4">
                        @foreach($posts as $post)
                            <div class="border rounded p-4 flex justify-between items-start">
                                <div>
                                    <a href="{{ route('posts.show', $post) }}" class="text-lg font-semibold text-blue-600 hover:underline">
                                        {{ $post->title }}
                                    </a>

                                    <div class="text-sm text-gray-500 mt-1">{{ $post->created_at->diffForHumans() }}</div>

                                    <p class="mt-2 text-gray-700">{{ \Illuminate\Support\Str::limit($post->content, 140) }}</p>
                                </div>

                                <div class="flex flex-col items-end gap-2">
                                    @include('components.post-badge', ['published' => true])

                                    <a href="{{ route('posts.edit', $post) }}" class="rounded-md bg-yellow-500 px-3 py-1 text-white text-sm">Edit</a>

                                    <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button class="rounded-md bg-red-600 px-3 py-1 text-white text-sm">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>

            <!-- Drafts (only visible to the owner) -->
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">Your drafts</h3>
                    <button onclick="document.getElementById('drafts-list').classList.toggle('hidden')" class="text-sm text-blue-600">Show / Hide</button>
                </div>

                <div id="drafts-list" class="{{ $drafts->isEmpty() ? 'hidden' : '' }}">
                    @if($drafts->isEmpty())
                        <p class="text-gray-500">No drafts yet.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($drafts as $d)
                                <div class="border rounded p-4 flex justify-between items-start">
                                    <div>
                                        <a href="{{ route('posts.edit', $d) }}" class="text-lg font-semibold text-blue-600 hover:underline">
                                            {{ $d->title ?: '(Untitled draft)' }}
                                        </a>
                                        <div class="text-sm text-gray-500 mt-1">{{ $d->created_at->diffForHumans() }}</div>
                                        <p class="mt-2 text-gray-700">{{ \Illuminate\Support\Str::limit($d->content, 120) }}</p>
                                    </div>

                                    <div class="flex flex-col items-end gap-2">
                                        @include('components.post-badge', ['published' => false])

                                        <a href="{{ route('posts.edit', $d) }}" class="rounded-md bg-yellow-500 px-3 py-1 text-white text-sm">Edit</a>

                                        <form action="{{ route('posts.destroy', $d) }}" method="POST" onsubmit="return confirm('Delete draft?')" class="inline">
                                            @csrf @method('DELETE')
                                            <button class="rounded-md bg-red-600 px-3 py-1 text-white text-sm">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
