<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Library') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-900 font-sans antialiased text-gray-100">
        <div class="relative min-h-screen flex flex-col">
            <!-- Header -->
            <!-- ADJUSTMENT: Dark background with backdrop blur for a modern look -->
            <header class="bg-gray-900/80 backdrop-blur-md border-b border-gray-800 sticky top-0 z-50 transition-all duration-300">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16">
                        <!-- Logo -->
                        <div class="flex items-center gap-2 font-bold text-xl tracking-tight">
                            <!-- Icon stays green -->
                            <svg class="w-8 h-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <!-- Text becomes white -->
                            <span class="text-white">Library</span>
                        </div>

                        <!-- Navigation -->
                        <nav class="flex gap-4 items-center">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Log in</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="hidden sm:inline-flex text-sm font-medium text-white bg-green-600 hover:bg-green-700 px-4 py-2 rounded-md shadow-sm transition-colors ring-1 ring-inset ring-green-500/20">
                                            Register
                                        </a>
                                    @endif
                                @endauth
                            @endif
                        </nav>
                    </div>
                </div>
            </header>

            <!-- Hero Section -->
            <main class="flex-grow relative bg-gray-900 overflow-hidden">
                <!-- Background decoration -->
                <div class="absolute inset-0 opacity-20 pointer-events-none">
                    <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-green-600 blur-3xl"></div>
                    <div class="absolute top-1/2 right-0 w-72 h-72 rounded-full bg-blue-600 blur-3xl"></div>
                </div>

                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center justify-center py-24 sm:py-32 lg:py-40">
                    <div class="text-center z-10">
                        <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl mb-6 drop-shadow-sm">
                            <span class="block">Manage your library</span>
                            <span class="block text-green-400 mt-1">with modern efficiency</span>
                        </h1>
                        <p class="mt-3 max-w-md mx-auto text-base text-gray-400 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl leading-relaxed">
                            Streamline book tracking, student management, and borrowing transactions. A complete, automated solution for your educational institution.
                        </p>
                        <div class="mt-8 max-w-md mx-auto sm:flex sm:justify-center md:mt-10 gap-4">
                            <div class="rounded-md shadow">
                                <a href="{{ route('login') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-green-600 hover:bg-green-700 md:py-4 md:text-lg md:px-10 transition-all hover:scale-105 shadow-green-900/20">
                                    Get Started
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0">
                                <a href="#" class="w-full flex items-center justify-center px-8 py-3 border border-gray-700 text-base font-medium rounded-md text-gray-300 bg-gray-800/50 hover:bg-gray-800 md:py-4 md:text-lg md:px-10 transition-all hover:scale-105 backdrop-blur-sm">
                                    Learn More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <!-- ADJUSTMENT: Dark background to match hero -->
            <footer class="bg-gray-900 border-t border-gray-800">
                <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 md:flex md:items-center md:justify-between lg:px-8">
                    <div class="flex justify-center space-x-6 md:order-2">
                    </div>
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 text-center text-base text-gray-400 lg:px-8">
                    <p>
                        &copy; 2025 Book Monitoring System. All rights reserved.
                    </p>
                </div>
                </div>
            </footer>
        </div>
    </body>
</html>