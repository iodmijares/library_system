<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Library'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased h-full">
    <div class="min-h-full flex">
        <!-- Desktop Sidebar -->
        @include('partials.sidebar')

        <!-- Mobile Sidebar (Off-canvas) -->
        <div id="mobile-menu-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-75 z-40 hidden transition-opacity" aria-hidden="true"></div>

        <div id="mobile-menu" class="fixed inset-0 flex z-40 hidden transform transition ease-in-out duration-300 translate-x-full" role="dialog" aria-modal="true">
            <div class="relative flex-1 flex flex-col max-w-xs w-full bg-white shadow-xl">
                <div class="absolute top-0 right-0 -mr-12 pt-2">
                    <button id="mobile-menu-close" type="button" class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                        <span class="sr-only">Close sidebar</span>
                        <!-- Heroicon name: outline/x -->
                        <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 h-0 overflow-y-auto pt-5 pb-4">
                     @include('partials.nav-content')
                </div>
            </div>
            <div class="flex-shrink-0 w-14">
                <!-- Force sidebar to shrink to fit close icon -->
            </div>
        </div>

        <!-- Main Column -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Header -->
            <header class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex items-center justify-between">
                 <div class="flex items-center gap-4">
                    <!-- Mobile menu button -->
                    <button id="mobile-menu-open" type="button" class="md:hidden -ml-0.5 -mt-0.5 h-12 w-12 inline-flex items-center justify-center rounded-md text-gray-500 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-green-500">
                        <span class="sr-only">Open sidebar</span>
                        <!-- Heroicon name: outline/menu -->
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
                        @yield('title')
                    </h1>
                </div>
                
                <div class="flex items-center gap-4">
                    @auth
                        <div class="flex items-center gap-3 hidden sm:flex">
                            <span class="text-sm font-medium text-gray-700">{{ auth()->user()->full_name ?? auth()->user()->name ?? auth()->user()->username ?? 'User' }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm text-gray-500 hover:text-gray-900 font-medium transition-colors">
                                    Log out
                                </button>
                            </form>
                        </div>
                        <!-- Mobile only logout icon/link could go here if needed, but sidebar has profile which links to edit -->
                    @else
                        <div class="space-x-4">
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">Log in</a>
                            <a href="{{ route('register') }}" class="text-sm font-medium text-green-600 hover:text-green-500">Register</a>
                        </div>
                    @endauth
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @include('partials.toast')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuOpen = document.getElementById('mobile-menu-open');
            const mobileMenuClose = document.getElementById('mobile-menu-close');
            const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
            const mobileMenu = document.getElementById('mobile-menu');

            function toggleMenu() {
                const isHidden = mobileMenu.classList.contains('hidden');
                
                if (isHidden) {
                    // Show
                    mobileMenu.classList.remove('hidden');
                    mobileMenuOverlay.classList.remove('hidden');
                    
                    // Small delay to allow display:block to apply before transition
                    setTimeout(() => {
                        mobileMenu.classList.remove('translate-x-full');
                        mobileMenu.classList.add('translate-x-0');
                        mobileMenuOverlay.classList.add('opacity-100');
                    }, 10);
                } else {
                    // Hide
                    mobileMenu.classList.remove('translate-x-0');
                    mobileMenu.classList.add('translate-x-full');
                    mobileMenuOverlay.classList.remove('opacity-100');

                    // Wait for transition to finish before hiding element
                    setTimeout(() => {
                        mobileMenu.classList.add('hidden');
                        mobileMenuOverlay.classList.add('hidden');
                    }, 300);
                }
            }

            if (mobileMenuOpen) mobileMenuOpen.addEventListener('click', toggleMenu);
            if (mobileMenuClose) mobileMenuClose.addEventListener('click', toggleMenu);
            if (mobileMenuOverlay) mobileMenuOverlay.addEventListener('click', toggleMenu);
        });
    </script>
</body>
</html>
