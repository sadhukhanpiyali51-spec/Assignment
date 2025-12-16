<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Manage Users</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="text-left text-sm text-gray-500">
                            <th class="p-2">ID</th>
                            <th class="p-2">Name</th>
                            <th class="p-2">Email</th>
                            <th class="p-2">Roles</th>
                            <th class="p-2">Posts</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        <tr class="border-t">
                            <td class="p-2">{{ $user->id }}</td>
                            <td class="p-2">{{ $user->name }}</td>
                            <td class="p-2">{{ $user->email }}</td>
                            <td class="p-2">{{ $user->roles->pluck('name')->join(', ') }}</td>
                            <td class="p-2">
                                <a href="{{ route('admin.posts.index', ['user' => $user->id]) }}" class="text-sm text-blue-600">
                                    View ({{ $user->posts()->count() }})
                                </a>
                            </td>
                            <td class="p-2 flex gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="rounded-md bg-yellow-500 px-3 py-1 text-white text-sm">Edit</a>
                                @if(!$user->hasRole('admin'))
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                        onsubmit="return confirm('Delete this user?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1 bg-red-600 text-white rounded text-sm">
                                            Delete
                                        </button>
                                    </form>
                                @else
                                    <span class="px-3 py-1 bg-gray-300 text-gray-700 text-sm rounded">
                                        Protected
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
