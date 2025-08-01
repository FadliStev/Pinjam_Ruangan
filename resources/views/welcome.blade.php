<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DIKPORA Peminjaman Ruangan</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss-slider@1.0.0/dist/tailwind-slider.min.css" rel="stylesheet" />
</head>

<body class="bg-gray-100">

    <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 flex items-center justify-between">
        <div class="flex items-center px-3 py-3">
            <!-- Logo -->
            <x-application-logo class="w-20 h-20 px-4 fill-current" />
            <span class="px-4 text-lg font-bold text-[#1b1b18] dark:text-[#EDEDEC]">D I K P O R A</span>
            <!-- Optional site name -->
        </div>


    </header>

    <section class="py-20 bg-green-900">
        <div class="container px-4 mx-auto text-center">
            <h2 class="mb-4 text-4xl font-bold text-white">Dinas Pendidikan, Kepemudaan, dan Olahraga</h2>
            <p class="mb-8 text-4xl font-bold text-white">Kabupaten Bantul</p>
            <p class="mb-8 text-lg text-white">Website Peminjaman Ruangan</p>
            <button class="px-6 py-3 font-bold bg-white rounded-full text-light-secondary hover:bg-green-100">
                @if (Route::has('login'))
                <nav class="flex items-center gap-4">
                    @auth
                    <a href="{{ url('/dashboard') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                        Dashboard
                    </a>
                    @else
                    <a href="{{ route('login') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                        Log in
                    </a>

                    {{-- Uncomment if you want to add a register link
                    @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                        Register
                    </a>
                    @endif --}}
                    @endauth
                </nav>
                @endif
            </button>
        </div>
    </section>

    <section class="py-12">
    <div class="container flex items-center justify-center px-4 mx-auto">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="p-6 bg-white rounded-lg shadow-md">
                <h3 class="mb-4 text-xl font-bold text-gray-800">Peminjaman Ruangan</h3>
                <p class="text-gray-600">Peminjaman ruangan dikhususkan untuk rapat pada waktu tertentu</p>
            </div>
        </div>
    </div>
</section>

    <footer class="py-6 bg-gray-800">
        <div class="container px-4 mx-auto text-center text-white">
            <p>&copy; 2025 DIKPORA. Dinas Pendidikan Pemuda dan Olahraga</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/tailwindcss-slider@1.0.0/dist/tailwind-slider.min.js"></script>
    <script>
        const slider = document.querySelector('.slider');
        const slides = slider.querySelectorAll('.slide');

        // Initialize the slider
        tailwindSlider.init(slider, {
            slides: slides,
            autoplay: true,
            interval: 5000,
            navigation: true,
        });
    </script>
</body>

</html>
