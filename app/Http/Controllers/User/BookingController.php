<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $rooms = Room::where('is_available', true)->get();
        return view('user.rooms.index', compact('rooms'));
    }

    public function show(Room $room)
    {
        return view('user.rooms.show', compact('room'));
    }

    public function create(Room $room)
    {
        return view('user.bookings.create', compact('room'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string'
        ]);

        $room = Room::findOrFail($validated['room_id']);
        
        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $days = $checkIn->diffInDays($checkOut);
        
        $validated['user_id'] = Auth::id();
        $validated['total_price'] = $room->price * $days;
        $validated['status'] = 'pending';

        Booking::create($validated);

        return redirect()->route('user.dashboard')->with('success', 'Booking created successfully');
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Booking cancelled successfully');
    }
}
