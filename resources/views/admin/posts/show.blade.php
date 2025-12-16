<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">View Post</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-2">{{ $post->title }}</h1>
                <p class="text-sm text-gray-500 mb-4">By {{ optional($post->author)->name }} • {{ $post->created_at->toDayDateTimeString() }}</p>

                <div class="prose">
                    {!! nl2br(e($post->content)) !!}
                </div>

                <div class="mt-6 flex gap-2">
                    <a href="{{ route('admin.posts.edit', $post) }}" class="rounded-md bg-yellow-500 px-3 py-1 text-white">Edit</a>

                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete post?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-md bg-red-600 px-3 py-1 text-white">Delete</button>
                    </form>

                    <a href="{{ route('admin.posts.index') }}" class="rounded-md bg-gray-200 px-3 py-1">Back</a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>