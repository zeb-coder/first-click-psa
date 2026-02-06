<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@firstclick.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Regular Users
        User::create([
            'name' => 'John Doe',
            'email' => 'user@firstclick.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@firstclick.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        // Create Rooms
        Room::create([
            'room_number' => '101',
            'type' => 'single',
            'description' => 'Cozy single room with a comfortable bed, perfect for solo travelers. Includes free Wi-Fi, TV, and air conditioning.',
            'price' => 79.99,
            'capacity' => 1,
            'is_available' => true
        ]);

        Room::create([
            'room_number' => '102',
            'type' => 'double',
            'description' => 'Spacious double room with two queen beds, ideal for couples or friends. Features a mini-fridge, coffee maker, and city view.',
            'price' => 129.99,
            'capacity' => 2,
            'is_available' => true
        ]);

        Room::create([
            'room_number' => '201',
            'type' => 'suite',
            'description' => 'Luxurious suite with separate living area, king-size bed, and premium amenities. Includes a work desk, sofa, and stunning views.',
            'price' => 249.99,
            'capacity' => 3,
            'is_available' => true
        ]);

        Room::create([
            'room_number' => '202',
            'type' => 'deluxe',
            'description' => 'Premium deluxe room with elegant decor, king bed, jacuzzi tub, and balcony. Perfect for a romantic getaway or special occasion.',
            'price' => 349.99,
            'capacity' => 2,
            'is_available' => true
        ]);

        Room::create([
            'room_number' => '301',
            'type' => 'suite',
            'description' => 'Executive suite with panoramic views, separate bedroom and living room, dining area, and luxury bathroom with rain shower.',
            'price' => 299.99,
            'capacity' => 4,
            'is_available' => true
        ]);

        Room::create([
            'room_number' => '302',
            'type' => 'double',
            'description' => 'Modern double room with contemporary design, two double beds, smart TV, and workspace. Great for business travelers.',
            'price' => 149.99,
            'capacity' => 2,
            'is_available' => false
        ]);

        // Create Sample Bookings
        Booking::create([
            'user_id' => 2,
            'room_id' => 1,
            'check_in' => now()->addDays(5),
            'check_out' => now()->addDays(8),
            'guests' => 1,
            'total_price' => 239.97,
            'status' => 'confirmed',
            'special_requests' => 'Late check-in please'
        ]);

        Booking::create([
            'user_id' => 3,
            'room_id' => 3,
            'check_in' => now()->addDays(10),
            'check_out' => now()->addDays(14),
            'guests' => 2,
            'total_price' => 999.96,
            'status' => 'pending'
        ]);
    }
}
