<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Comment</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('comments.update', $comment) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Comment</label>
                        <textarea name="body" rows="6"
                                  class="block w-full rounded-md border-gray-300 p-3"
                                  required>{{ old('body', $comment->body) }}</textarea>
                    </div>

                    <div class="flex gap-3">
                        <button class="px-4 py-2 bg-indigo-600 text-white rounded">Save</button>
                        <a href="{{ route('posts.show', $comment->post) }}" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>