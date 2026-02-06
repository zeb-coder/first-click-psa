<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Room') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Room Number</label>
                            <input type="text" name="room_number" value="{{ old('room_number', $room->room_number) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                            @error('room_number')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Type</label>
                            <select name="type" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                                <option value="single" {{ $room->type == 'single' ? 'selected' : '' }}>Single</option>
                                <option value="double" {{ $room->type == 'double' ? 'selected' : '' }}>Double</option>
                                <option value="suite" {{ $room->type == 'suite' ? 'selected' : '' }}>Suite</option>
                                <option value="deluxe" {{ $room->type == 'deluxe' ? 'selected' : '' }}>Deluxe</option>
                            </select>
                            @error('type')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                            <textarea name="description" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>{{ old('description', $room->description) }}</textarea>
                            @error('description')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Price per Night</label>
                            <input type="number" name="price" step="0.01" value="{{ old('price', $room->price) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                            @error('price')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Capacity (Guests)</label>
                            <input type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                            @error('capacity')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Availability</label>
                            <select name="is_available" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                                <option value="1" {{ $room->is_available ? 'selected' : '' }}>Available</option>
                                <option value="0" {{ !$room->is_available ? 'selected' : '' }}>Unavailable</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            @if($room->image)
                                <img src="{{ asset('storage/' . $room->image) }}" alt="Current Room Image" class="w-32 h-32 object-cover rounded mb-2">
                            @endif
                            <label class="block text-gray-700 text-sm font-bold mb-2">Room Image</label>
                            <input type="file" name="image" accept="image/*" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                            @error('image')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Room
                            </button>
                            <a href="{{ route('admin.rooms.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
