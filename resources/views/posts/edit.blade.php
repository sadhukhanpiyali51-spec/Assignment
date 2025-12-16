<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">{{ __('Edit Post') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-100 p-3 text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @php
                    $isPublished = !is_null($post->published_at);
                @endphp

                <form action="{{ route('posts.update', $post) }}" method="POST" id="edit-post-form">
                    @csrf
                    @method('PUT')

                    {{-- Title --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Title</label>
                        <input type="text" name="title"
                               value="{{ old('title', $post->title) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2">
                    </div>

                    {{-- Content --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Content</label>
                        <textarea name="content" rows="8" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2">{{ old('content', $post->content) }}</textarea>
                    </div>

                    {{-- Publish Controls --}}
                    <div class="border-t pt-4 mt-4">
                        @if(!$isPublished)
                            {{-- Show when post is a draft --}}
                            <div class="flex items-center">
                                <input id="publish_now" type="checkbox" name="published" value="1"
                                       class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                <label for="publish_now" class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                    Publish now
                                </label>
                            </div>
                        @else
                            {{-- Show when post is already published --}}
                            <p class="text-green-600 text-sm mb-2">
                                This post is currently <strong>Published</strong>.
                            </p>

                            <div class="flex items-center">
                                <input id="mark_draft" type="checkbox" name="draft" value="1"
                                       class="h-4 w-4 rounded border-gray-300 text-red-600 focus:ring-red-500">
                                <label for="mark_draft" class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                    Mark as Draft
                                </label>
                            </div>
                        @endif
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center gap-3 mt-6">
                        <button id="submit-button" type="submit"
                            class="rounded-md bg-blue-600 px-4 py-2 text-white">
                            {{ $isPublished ? 'Update Post' : 'Update Draft' }}
                        </button>

                        <a href="{{ route('posts.show', $post) }}" class="text-sm text-gray-600">Cancel</a>
                    </div>

                </form>
            </div>

        </div>
    </div>

    {{-- JS for dynamic button label --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const publishNow = document.getElementById('publish_now');
            const markDraft = document.getElementById('mark_draft');
            const submitButton = document.getElementById('submit-button');

            if (publishNow) {
                publishNow.addEventListener("change", () => {
                    submitButton.textContent = publishNow.checked
                        ? 'Update & Publish'
                        : 'Update Draft';
                });
            }

            if (markDraft) {
                markDraft.addEventListener("change", () => {
                    submitButton.textContent = markDraft.checked
                        ? 'Update & Unpublish'
                        : 'Update Post';
                });
            }
        });
    </script>

</x-app-layout>
