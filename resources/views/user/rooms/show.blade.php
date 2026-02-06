<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Room Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if($room->image)
                    <img src="{{ asset('storage/' . $room->image) }}" alt="Room {{ $room->room_number }}" class="w-full h-96 object-cover">
                @else
                    <div class="w-full h-96 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-400 text-xl">No Image Available</span>
                    </div>
                @endif

                <div class="p-8">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h1 class="text-3xl font-bold mb-2">Room {{ $room->room_number }}</h1>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">{{ ucfirst($room->type) }}</span>
                        </div>
                        <div class="text-right">
                            <div class="text-3xl font-bold text-blue-600">${{ number_format($room->price, 2) }}</div>
                            <div class="text-gray-600 text-sm">per night</div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="font-bold text-lg mb-2">Description</h3>
                        <p class="text-gray-700">{{ $room->description }}</p>
                    </div>

                    <div class="mb-6">
                        <h3 class="font-bold text-lg mb-3">Room Details</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <span>Capacity: <strong>{{ $room->capacity }} guests</strong></span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Status: <strong class="text-green-600">{{ $room->is_available ? 'Available' : 'Unavailable' }}</strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <a href="{{ route('user.rooms.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded">
                            Back to Rooms
                        </a>
                        @if($room->is_available)
                            <a href="{{ route('user.bookings.create', $room) }}" class="flex-1 bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded text-center">
                                Book This Room
                            </a>
                        @else
                            <button disabled class="flex-1 bg-gray-300 text-gray-600 font-bold py-3 px-6 rounded cursor-not-allowed">
                                Room Unavailable
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
