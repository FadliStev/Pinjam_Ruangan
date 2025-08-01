<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-light-text dark:text-gray-100">
                {{ __('User') }}
            </h2>

        </div>
    </x-slot>

    <div class="py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <a href="{{ route('user.create') }}"
                class="inline-flex items-center px-4 py-2 font-semibold text-white bg-indigo-600 border border-transparent rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Create User
            </a>
        @if(session('success'))
        <div class="p-4 mb-4 text-green-800 bg-green-100 rounded">
            {{ session('success') }}
        </div>
        @endif

        <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200 table-auto dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-300">
                            Nama</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-300">
                            Jabatan</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-300">
                            Email</th>
                        <th scope="col" class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                    @forelse ($users as $user)
                    <tr>
                        <td class="px-6 py-4 text-gray-900 whitespace-nowrap dark:text-gray-100">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-gray-900 whitespace-nowrap dark:text-gray-100">{{
                            $user->role?->role_name }}</td>
                        <td class="px-6 py-4 text-gray-900 whitespace-nowrap dark:text-gray-100">{{ $user->email }}</td>
                        <td class="px-6 py-4 space-x-2 text-sm font-medium text-right whitespace-nowrap">
                            <a href="{{ route('user.show', $user) }}"
                                class="text-indigo-600 hover:text-indigo-900">View</a>
                            <a href="{{ route('user.edit', $user) }}"
                                class="text-yellow-600 hover:text-yellow-900">Edit</a>
                            <form action="{{ route('user.destroy', $user) }}" method="POST" class="inline"
                                onsubmit="return confirm('Are you sure you want to delete this user?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">No users found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
