{{-- resources/views/admin/posts/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Edit Post') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-md bg-red-50 p-3 text-red-700">
                    <ul class="list-disc ms-5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('admin.posts.update', $post) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Title</label>
                        <input type="text" name="title" value="{{ old('title', $post->title) }}"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:ring focus:ring-blue-200 p-2"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Content</label>
                        <textarea name="content" rows="10"
                                  class="block w-full rounded-md border-gray-300 shadow-sm focus:ring focus:ring-blue-200 p-3"
                                  required>{{ old('content', $post->content) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="published" value="1"
                                   {{ old('published', $post->published_at) ? 'checked' : '' }}
                                   class="rounded">
                            <span class="ms-2 text-sm text-gray-600"> Mark as published</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-white">Save Changes</button>
                        <a href="{{ route('admin.posts.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-sm">Back to Posts</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>