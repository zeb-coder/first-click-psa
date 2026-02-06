<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Book Room') }} {{ $room->room_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Room Info -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    @if($room->image)
                        <img src="{{ asset('storage/' . $room->image) }}" alt="Room" class="w-full h-64 object-cover">
                    @endif
                    <div class="p-6">
                        <h3 class="font-bold text-xl mb-2">Room {{ $room->room_number }}</h3>
                        <p class="text-gray-600 mb-4">{{ $room->description }}</p>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Type:</span>
                                <span class="font-semibold">{{ ucfirst($room->type) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Capacity:</span>
                                <span class="font-semibold">{{ $room->capacity }} guests</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Price per night:</span>
                                <span class="font-bold text-lg text-blue-600">${{ number_format($room->price, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Form -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="font-bold text-xl mb-4">Booking Details</h3>
                        
                        <form action="{{ route('user.bookings.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $room->id }}">

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Check In Date</label>
                                <input type="date" name="check_in" value="{{ old('check_in') }}" min="{{ date('Y-m-d') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                                @error('check_in')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Check Out Date</label>
                                <input type="date" name="check_out" value="{{ old('check_out') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                                @error('check_out')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Number of Guests</label>
                                <input type="number" name="guests" value="{{ old('guests', 1) }}" min="1" max="{{ $room->capacity }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                                @error('guests')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                                <p class="text-xs text-gray-500 mt-1">Maximum: {{ $room->capacity }} guests</p>
                            </div>

                            <div class="mb-6">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Special Requests (Optional)</label>
                                <textarea name="special_requests" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" placeholder="Any special requirements...">{{ old('special_requests') }}</textarea>
                                @error('special_requests')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>

                            <div class="flex gap-3">
                                <a href="{{ route('user.rooms.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                    Cancel
                                </a>
                                <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Confirm Booking
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
