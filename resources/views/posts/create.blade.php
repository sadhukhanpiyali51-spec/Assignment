<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">{{ __('Create Post') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- Validation errors --}}
                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-100 p-3 text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Create Post Form --}}
                <form action="{{ route('posts.store') }}" method="POST" id="create-post-form">
                    @csrf

                    {{-- Title --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Title</label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2">
                    </div>

                    {{-- Content --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Content</label>
                        <textarea name="content" rows="8" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2">{{ old('content') }}</textarea>
                    </div>

                    {{-- Publish checkbox --}}
                    <div class="mb-4 flex items-center">
                        <input id="publish_now" type="checkbox" name="published" value="1"
                               class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                               {{ old('published') ? 'checked' : '' }}>
                        <label for="publish_now" class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                            Publish now
                        </label>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center gap-3 mt-4">
                        <button id="submit-button" type="submit"
                                class="rounded-md bg-green-600 px-4 py-2 text-white">
                            {{ old('published') ? 'Create & Publish' : 'Save as Draft' }}
                        </button>

                        <a href="{{ route('posts.index') }}" class="text-sm text-gray-600">Cancel</a>
                    </div>
                </form>

            </div>

        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const publishCheckbox = document.getElementById('publish_now');
            const submitButton = document.getElementById('submit-button');

            function toggleButtonText() {
                submitButton.textContent =
                    publishCheckbox.checked ? 'Create & Publish' : 'Save as Draft';
            }

            publishCheckbox.addEventListener('change', toggleButtonText);
            toggleButtonText();
        });
    </script>
</x-app-layout>