<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'room', 'payment'])->latest()->paginate(10);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'room', 'payment', 'room.facilities']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:confirmed,cancelled,completed',
            'payment_status' => 'nullable|in:paid,rejected',
        ]);

        $booking->update(['status' => $validated['status']]);

        if ($request->has('payment_status') && $booking->payment) {
            $booking->payment->update(['status' => $validated['payment_status']]);

            // If payment is paid, we can optionally set pagid_at
            if ($validated['payment_status'] === 'paid') {
                $booking->payment->update(['paid_at' => now()]);
            }
        }

        return redirect()->route('admin.bookings.show', $booking->id)->with('success', 'Booking status updated successfully.');
    }

    // Optional: Delete booking
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted.');
    }
}
