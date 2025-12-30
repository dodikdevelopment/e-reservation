<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::query();

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->available($request->start_date, $request->end_date);
        }

        $rooms = $query->where('status', 'available')->paginate(12);

        return view('member.rooms.index', compact('rooms'));
    }

    public function show(Room $room)
    {
        $room->load('facilities');
        return view('member.rooms.show', compact('room'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        // Check availability strictly
        $room = Room::findOrFail($validated['room_id']);
        $isAvailable = Room::where('id', $room->id)
            ->available($validated['check_in_date'], $validated['check_out_date'])
            ->exists();

        if (!$isAvailable) {
            return back()->with('error', 'Room is not available for the selected dates.');
        }

        // Calculate days and price
        $start = \Carbon\Carbon::parse($validated['check_in_date']);
        $end = \Carbon\Carbon::parse($validated['check_out_date']);
        $days = $start->diffInDays($end);
        $totalPrice = $days * $room->price;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'room_id' => $room->id,
            'check_in_date' => $validated['check_in_date'],
            'check_out_date' => $validated['check_out_date'],
            'total_price' => $totalPrice,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        return redirect()->route('member.bookings.payment', $booking);
    }

    public function myBookings()
    {
        $bookings = Booking::where('user_id', auth()->id())->with('room')->latest()->paginate(10);
        return view('member.bookings.index', compact('bookings'));
    }

    public function payment(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }
        return view('member.bookings.payment', compact('booking'));
    }

    public function storePayment(Request $request, Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'proof_image' => 'required|image|max:2048',
            'bank_name' => 'required|string',
            'account_name' => 'required|string',
            'account_number' => 'required|string',
        ]);

        $path = $request->file('proof_image')->store('payments', 'public');

        Payment::create([
            'user_id' => auth()->id(),
            'booking_id' => $booking->id,
            'type' => 'booking',
            'amount' => $booking->total_price,
            'proof_image' => $path,
            'bank_name' => $validated['bank_name'],
            'account_name' => $validated['account_name'],
            'account_number' => $validated['account_number'],
            'status' => 'pending',
        ]);

        // Update booking status to indicate payment is uploaded/waiting approval?
        // Usually booking stays pending until Admin approves payment.

        return redirect()->route('member.bookings.index')->with('success', 'Payment proof uploaded. Waiting for confirmation.');
    }
}
