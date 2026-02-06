<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=playfair-display:400,700|inter:300,400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            .font-playfair { font-family: 'Playfair Display', serif; }
            body { font-family: 'Inter', sans-serif; }
        </style>
    </head>
    <body class="antialiased bg-stone-50">
        <div class="min-h-screen flex">
            <!-- Left Side - Image/Branding -->
            <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-stone-900 to-stone-800 relative overflow-hidden">
                <div class="absolute inset-0 bg-black opacity-40"></div>
                <div class="relative z-10 flex flex-col justify-between p-12 text-white">
                    <!-- Logo -->
                    <a href="/" class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-amber-600 flex items-center justify-center">
                            <span class="text-white font-bold text-2xl">FC</span>
                        </div>
                        <span class="font-playfair text-2xl tracking-wider">FIRST CLICK</span>
                    </a>

                    <!-- Content -->
                    <div class="max-w-md">
                        <h1 class="font-playfair text-5xl font-bold mb-6 leading-tight">
                            Welcome to Luxury
                        </h1>
                        <p class="text-lg text-gray-300 leading-relaxed">
                            Experience unparalleled comfort and elegance in the heart of the city. Your perfect escape awaits.
                        </p>
                        
                        <!-- Features -->
                        <div class="mt-12 space-y-4">
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">5-Star Luxury Accommodation</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Premium Amenities & Services</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Prime City Center Location</span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="text-sm text-gray-400">
                        &copy; 2026 First Click. All rights reserved.
                    </div>
                </div>
            </div>

            <!-- Right Side - Form -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
                <div class="w-full max-w-md">
                    <!-- Mobile Logo -->
                    <div class="lg:hidden mb-8 text-center">
                        <a href="/" class="inline-flex items-center gap-2">
                            <div class="w-10 h-10 bg-amber-600 flex items-center justify-center">
                                <span class="text-white font-bold text-xl">FC</span>
                            </div>
                            <span class="font-playfair text-xl tracking-wider text-gray-900">FIRST CLICK</span>
                        </a>
                    </div>

                    <!-- Form Container -->
                    <div class="bg-white rounded-2xl shadow-xl p-8 md:p-10">
                        {{ $slot }}
                    </div>

                    <!-- Back to Home -->
                    <div class="mt-6 text-center">
                        <a href="/" class="text-sm text-gray-600 hover:text-amber-600 transition">
                            ← Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
