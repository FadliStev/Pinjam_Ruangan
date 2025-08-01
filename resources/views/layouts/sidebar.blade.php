<div :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
    class="fixed inset-y-0 z-30 flex-shrink-0 w-64 transition-transform duration-200 ease-in-out transform bg-white border-r dark:bg-gray-900 dark:border-gray-700 lg:translate-x-0">
    <nav class="flex flex-col h-full px-4 py-6 bg-gradient-to-r from-light-background to-light-primary dark:bg-gray-900">
        <!-- Logo -->
        <div class="flex items-center justify-center pb-5 bg-gradient-to-r from-light-background to-light-primary dark:bg-gray-900">
            <a href="{{ route('dashboard') }}">
                <x-application-logo class="w-20 h-20 fill-current" />
            </a>
        </div>

        <!-- Navigation -->
        <div class="flex-col p-6 space-y-6">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <div class="flex items-center text-white hover:text-gray-800">
                    <x-home-icon class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stoke="currentColor" />
                    {{ __('Dashboard') }}
                </div>
            </x-nav-link>
            <x-nav-link :href="route('pinjam_ruangan.index')" :active="request()->routeIs('pinjam_ruangan.index')">
                <div class="flex items-center text-white hover:text-gray-800">
                    <x-book-icon class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24"
                        stoke="currentColor" />
                    {{ __('Pinjam Ruangan') }}
                </div>
            </x-nav-link>
            @if (Auth::user()->role->role_name == 'admin')
            <x-nav-link :href="route('user.index')" :active="request()->routeIs('user.index')">
                <div class="flex items-center text-white hover:text-gray-800">
                    <x-user-icon class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24"
                        stoke="currentColor" />
                    {{ __('User Page') }}
                </div>
            </x-nav-link>
            @endif
        </div>
    </nav>
</div>

<!-- Overlay for Mobile -->
<div x-show="sidebarOpen"
    @click="sidebarOpen = false"
    class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden">
</div>
