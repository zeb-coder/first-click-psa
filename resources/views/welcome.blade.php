<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>First Click Luxury Hotel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,700|inter:300,400,500,600&display=swap" rel="stylesheet" />
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .hero-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800"><rect fill="%23222" width="1200" height="800"/></svg>');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
        }
    </style>
</head>
<body class="bg-white text-gray-900">
    <!-- Navigation -->
    <nav class="absolute top-0 left-0 right-0 z-50 bg-transparent">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-amber-600 flex items-center justify-center">
                        <span class="text-white font-bold text-xl">FC</span>
                    </div>
                    <span class="text-white font-playfair text-xl tracking-wider">FIRST CLICK</span>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8 text-white text-sm tracking-wider">
                    <a href="#home" class="hover:text-amber-500 transition">HOME</a>
                    <a href="#rooms" class="hover:text-amber-500 transition">ROOMS & SUITES</a>
                    <a href="#facilities" class="hover:text-amber-500 transition">FACILITIES</a>
                    <a href="#about" class="hover:text-amber-500 transition">ABOUT</a>
                    <a href="#contact" class="hover:text-amber-500 transition">CONTACT</a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('user.rooms.index') }}" class="text-white hover:text-amber-500 text-sm tracking-wider transition">ROOMS</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-white hover:text-amber-500 text-sm tracking-wider transition">DASHBOARD</a>
                        @else
                            <a href="{{ route('user.dashboard') }}" class="text-white hover:text-amber-500 text-sm tracking-wider transition">MY BOOKINGS</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-2 text-sm tracking-wider transition">
                                LOGOUT
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-white hover:bg-gray-100 text-gray-900 px-6 py-2 text-sm tracking-wider transition font-semibold">
                            LOGIN
                        </a>
                        <a href="{{ route('register') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-2 text-sm tracking-wider transition">
                            REGISTER
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-bg flex items-center justify-center text-white">
        <div class="text-center px-6">
            <div class="flex justify-center mb-6">
                <div class="flex gap-1">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-6 h-6 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
            </div>
            
            <h1 class="font-playfair text-5xl md:text-7xl font-bold mb-6 tracking-wide">
                FIRST CLICK LUXURY HOTEL
            </h1>
            
            <p class="text-lg md:text-xl text-gray-300 mb-8 max-w-2xl mx-auto leading-relaxed">
                Located in the heart of the city, discover unparalleled comfort and elegance.<br>
                Your perfect escape awaits for an unforgettable experience.
            </p>
            
            @guest
                <a href="{{ route('register') }}" class="inline-block bg-amber-600 hover:bg-amber-700 text-white px-10 py-4 text-sm tracking-widest font-semibold transition">
                    BOOK NOW
                </a>
            @else
                <a href="{{ route('user.rooms.index') }}" class="inline-block bg-amber-600 hover:bg-amber-700 text-white px-10 py-4 text-sm tracking-widest font-semibold transition">
                    EXPLORE ROOMS
                </a>
            @endguest
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <!-- Feature 1 -->
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto mb-6 flex items-center justify-center">
                        <svg class="w-12 h-12 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold mb-3">Ice pool in the heart of the city</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Heated to perfection for your leisure. Enjoy a refreshing dip any time.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto mb-6 flex items-center justify-center">
                        <svg class="w-12 h-12 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold mb-3">Luxurious, modern and comfortable</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Experience a luxurious, modern, and fully equipped room for your comfort.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto mb-6 flex items-center justify-center">
                        <svg class="w-12 h-12 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold mb-3">Friendly and welcoming staff</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Our friendly and welcoming staff ensure a delightful stay every time.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto mb-6 flex items-center justify-center">
                        <svg class="w-12 h-12 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold mb-3">Best prices and great deals</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Enjoy competitive rates with transparent pricing. No hidden fees.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-stone-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Images -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="h-64 bg-stone-300 rounded-lg"></div>
                    <div class="h-64 bg-stone-400 rounded-lg mt-8"></div>
                </div>

                <!-- Content -->
                <div>
                    <p class="text-amber-600 text-sm tracking-widest mb-4">WELCOME TO FIRST CLICK</p>
                    <h2 class="font-playfair text-4xl md:text-5xl font-bold mb-6">
                        Luxury hotel in the<br>heart of the city.
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        First Click Luxury Hotel offers the best of both worlds: 5-star modern facilities, perfect for relaxation and elegance. Strategically located in the heart of the city, our hotel provides easy access to major attractions while offering a peaceful retreat from the bustling city life.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        Our hotel is a perfect blend of modern luxury and timeless elegance, offering world-class amenities and exceptional service to ensure your stay is nothing short of extraordinary.
                    </p>
                    
                    <div class="grid grid-cols-3 gap-8 mb-8">
                        <div class="text-center">
                            <div class="flex items-center justify-center mb-2">
                                <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">4.9/5</p>
                            <p class="text-sm text-gray-600">Guest Rating</p>
                        </div>
                        <div class="text-center">
                            <div class="flex items-center justify-center mb-2">
                                <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">5.5k+</p>
                            <p class="text-sm text-gray-600">Happy Guests</p>
                        </div>
                        <div class="text-center">
                            <div class="flex items-center justify-center mb-2">
                                <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">4.8/5</p>
                            <p class="text-sm text-gray-600">Facilities Rating</p>
                        </div>
                    </div>

                    <a href="{{ route('register') }}" class="inline-block bg-amber-600 hover:bg-amber-700 text-white px-8 py-3 text-sm tracking-wider transition">
                        LEARN MORE
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Rooms Section -->
    <section id="rooms" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-amber-600 text-sm tracking-widest mb-4">DISCOVER OUR COLLECTION</p>
                <h2 class="font-playfair text-4xl md:text-5xl font-bold mb-6">Room and suite collection</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Room Image -->
                <div class="order-2 lg:order-1">
                    <div class="h-96 bg-stone-300 rounded-lg"></div>
                </div>

                <!-- Room Details -->
                <div class="order-1 lg:order-2">
                    <p class="text-sm text-gray-500 mb-2">From <span class="text-2xl font-bold text-gray-900">$210</span> / night</p>
                    <h3 class="font-playfair text-3xl font-bold mb-6">Standard room</h3>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Discover the perfect blend of comfort and convenience in our Standard Room. Designed with your relaxation in mind, this room offers a cozy retreat after a day of exploring the city.
                    </p>

                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="flex items-center gap-2 text-sm text-gray-700">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Room Size: 25m²</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-700">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>1 King Bed</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-700">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span>2 Guests</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-700">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>City View</span>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <a href="{{ route('register') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-8 py-3 text-sm tracking-wider transition">
                            BOOK NOW
                        </a>
                        <a href="{{ route('user.rooms.index') }}" class="border-2 border-gray-900 hover:bg-gray-900 hover:text-white px-8 py-3 text-sm tracking-wider transition">
                            VIEW ROOMS
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section id="facilities" class="py-20 bg-stone-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-amber-600 text-sm tracking-widest mb-4">PREMIUM SERVICES</p>
                <h2 class="font-playfair text-4xl md:text-5xl font-bold mb-6">Facilities and amenities</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Facility 1 -->
                <div class="bg-white p-8 rounded-lg hover:shadow-lg transition">
                    <div class="w-12 h-12 mb-6">
                        <svg class="w-full h-full text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold mb-3">High Speed Wifi</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Stay connected with complimentary high-speed internet throughout the hotel.
                    </p>
                </div>

                <!-- Facility 2 -->
                <div class="bg-white p-8 rounded-lg hover:shadow-lg transition">
                    <div class="w-12 h-12 mb-6">
                        <svg class="w-full h-full text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold mb-3">Heating Space</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Enjoy optimal comfort with our advanced climate control in every room.
                    </p>
                </div>

                <!-- Facility 3 -->
                <div class="bg-white p-8 rounded-lg hover:shadow-lg transition">
                    <div class="w-12 h-12 mb-6">
                        <svg class="w-full h-full text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold mb-3">Restaurant & Bar</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Indulge in exquisite dining experiences at our world-class restaurant.
                    </p>
                </div>

                <!-- Facility 4 -->
                <div class="bg-white p-8 rounded-lg hover:shadow-lg transition">
                    <div class="w-12 h-12 mb-6">
                        <svg class="w-full h-full text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold mb-3">24/7 Concierge</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Our dedicated team is available round the clock for your needs.
                    </p>
                </div>

                <!-- Facility 5 -->
                <div class="bg-white p-8 rounded-lg hover:shadow-lg transition">
                    <div class="w-12 h-12 mb-6">
                        <svg class="w-full h-full text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold mb-3">Fitness Center</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Maintain your fitness routine in our state-of-the-art gym facility.
                    </p>
                </div>

                <!-- Facility 6 -->
                <div class="bg-white p-8 rounded-lg hover:shadow-lg transition">
                    <div class="w-12 h-12 mb-6">
                        <svg class="w-full h-full text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold mb-3">Swimming Pool</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Relax and unwind in our premium outdoor swimming pool area.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gray-900 text-white">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <p class="text-amber-500 text-sm tracking-widest mb-4">EXPERIENCE LUXURY</p>
            <h2 class="font-playfair text-4xl md:text-5xl font-bold mb-6">
                Explore First Click Luxury Hotel
            </h2>
            <p class="text-gray-300 text-lg mb-8 leading-relaxed">
                Immerse yourself in unparalleled luxury and comfort. Book your stay today and experience the finest hospitality.
            </p>
            @guest
                <a href="{{ route('register') }}" class="inline-block bg-amber-600 hover:bg-amber-700 text-white px-10 py-4 text-sm tracking-widest font-semibold transition">
                    BOOK YOUR STAY
                </a>
            @else
                <a href="{{ route('user.rooms.index') }}" class="inline-block bg-amber-600 hover:bg-amber-700 text-white px-10 py-4 text-sm tracking-widest font-semibold transition">
                    VIEW AVAILABLE ROOMS
                </a>
            @endguest
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-stone-900 text-gray-300 py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <!-- About -->
                <div>
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-10 h-10 bg-amber-600 flex items-center justify-center">
                            <span class="text-white font-bold text-xl">FC</span>
                        </div>
                        <span class="text-white font-playfair text-xl tracking-wider">FIRST CLICK</span>
                    </div>
                    <p class="text-sm leading-relaxed text-gray-400">
                        Experience luxury and comfort in the heart of the city. Your perfect escape awaits.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white font-semibold mb-4 tracking-wider">QUICK LINKS</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#home" class="hover:text-amber-500 transition">Home</a></li>
                        <li><a href="#rooms" class="hover:text-amber-500 transition">Rooms & Suites</a></li>
                        <li><a href="#facilities" class="hover:text-amber-500 transition">Facilities</a></li>
                        <li><a href="#about" class="hover:text-amber-500 transition">About Us</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-white font-semibold mb-4 tracking-wider">CONTACT</h3>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>123 Luxury Avenue, City Center</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>info@firstclick.com</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>+1 (555) 123-4567</span>
                        </li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h3 class="text-white font-semibold mb-4 tracking-wider">NEWSLETTER</h3>
                    <p class="text-sm text-gray-400 mb-4">Subscribe for exclusive offers and updates.</p>
                    <div class="flex gap-2">
                        <input type="email" placeholder="Your email" class="flex-1 px-4 py-2 bg-stone-800 border border-stone-700 text-sm focus:outline-none focus:border-amber-600">
                        <button class="bg-amber-600 hover:bg-amber-700 px-4 py-2 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="border-t border-stone-800 pt-8 flex flex-col md:flex-row justify-between items-center text-sm">
                <p class="text-gray-400">&copy; 2026 First Click Luxury Hotel. All rights reserved.</p>
                <div class="flex gap-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-amber-500 transition">Privacy Policy</a>
                    <a href="#" class="hover:text-amber-500 transition">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
