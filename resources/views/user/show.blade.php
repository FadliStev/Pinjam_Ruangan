<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-light-text dark:text-gray-100">
                {{ __('User Details') }}
            </h2>

        </div>
    </x-slot>

    <div class="max-w-xl py-6 mx-auto sm:px-6 lg:px-8">
        <a href="{{ route('user.edit', $user) }}" class="font-semibold text-yellow-600 hover:text-yellow-900">
                Edit User
            </a>
        <div class="p-6 space-y-4 text-gray-900 bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg dark:text-gray-100">
            <div>
                <h3 class="text-lg font-semibold">Nama</h3>
                <p>{{ $user->name }}</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold">Jabatan</h3>
                <p>{{ $user->role ? $user->role->role_name : 'No Role Assigned' }}</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold">Email</h3>
                <p>{{ $user->email }}</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold">Created At</h3>
                <p>{{ $user->created_at->format('F j, Y, g:i a') }}</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold">Updated At</h3>
                <p>{{ $user->updated_at->format('F j, Y, g:i a') }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
