{{-- resources/views/admin/posts/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Create Post') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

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
                <form action="{{ route('admin.posts.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Title</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               class="block w-full rounded-md border-gray-300 shadow-sm focus:ring focus:ring-blue-200 p-2"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Author (optional)</label>
                        <select name="user_id" class="block w-full rounded-md border-gray-300 p-2">
                            <option value="">{{ __('Use current user') }}</option>
                            @foreach(\App\Models\User::orderBy('name')->get() as $u)
                                <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
                                    {{ $u->name }} &lt;{{ $u->email }}&gt;
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Content</label>
                        <textarea name="content" rows="8"
                                  class="block w-full rounded-md border-gray-300 shadow-sm focus:ring focus:ring-blue-200 p-3"
                                  required>{{ old('content') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="published" value="1" class="rounded">
                            <span class="ms-2 text-sm text-gray-600">Mark as published</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-white">Create Post</button>
                        <a href="{{ route('admin.posts.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-sm">Back to Posts</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>