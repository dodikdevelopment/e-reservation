<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\NightTransfer;
use App\Models\User;

class TimeShareController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $user->load(['memberProfile', 'bookings']);

        // Get other members for transfer dropdown
        $otherMembers = User::where('role', 'member')
            ->where('id', '!=', $user->id)
            ->with('memberProfile')
            ->get();

        return view('member.timeshare', compact('user', 'otherMembers'));
    }

    public function putOnMarket(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'nights_count' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        /** @var \App\Models\User $sender */
        $sender = auth()->user();

        // Check if sender has enough nights
        if ($sender->memberProfile->total_night_left < $request->nights_count) {
            return back()->with('error', 'Insufficient nights balance.');
        }

        // Deduct nights from sender immediately
        $sender->memberProfile->decrement('total_night_left', $request->nights_count);

        NightTransfer::create([
            'sender_id' => $sender->id,
            'receiver_id' => $request->receiver_id,
            'nights_count' => $request->nights_count,
            'status' => 'pending',
            'notes' => $request->notes
        ]);

        return back()->with('success', 'Nights transferred successfully. Waiting for recipient to accept.');
    }

    public function claim(NightTransfer $transfer)
    {
        if ($transfer->receiver_id !== auth()->id()) {
            abort(403);
        }

        if ($transfer->status !== 'pending') {
            return back()->with('error', 'This transfer has already been processed.');
        }

        $transfer->update(['status' => 'accepted']);

        /** @var \App\Models\User $receiver */
        $receiver = auth()->user();
        $receiver->memberProfile->increment('total_night_left', $transfer->nights_count);

        return back()->with('success', 'Nights claimed successfully added to your balance.');
    }

    public function book(Request $request)
    {
        $request->validate([
            'check_in_date' => 'required|date|after_or_equal:today',
        ]);

        /** @var \App\Models\User $user */
        $user = auth()->user();
        $user->load('memberProfile');

        // Check if member has enough nights
        if ($user->memberProfile->total_night_left < 7) {
            return back()->with('error', 'You need at least 7 nights of quota to make a booking.');
        }

        $checkIn = \Carbon\Carbon::parse($request->check_in_date);
        $checkOut = $checkIn->copy()->addDays(6); // 7 nights total (day 1 to day 7) - checkout on day 7 usually implies staying 6 nights in hotel logic, but user said "start 15 end 21" which is 7 days inclusive.
        // Clarification: "s.d 21" usually means checkout on 21st. 15, 16, 17, 18, 19, 20 = 6 nights. 
        // User said: "6 hari berikutnya adalah berurut, misal book tgl 15 november 2025 maka selesai di tahun itu adalah 21 november 2025"
        // 15 to 21 is 6 nights span. (21-15 = 6).
        // BUT "menggunakan 7 malam berturut". 7 nights usually means checkout is 7 days AFTER checkin.
        // If checkin 15, 7 nights means checkout 22. (15,16,17,18,19,20,21 stay).
        // Let's re-read: "misal book tgl 15 november 2025 maka selesai di tahun itu adalah 21 november 2025".
        // 15th to 21st is 7 days inclusive (15,16,17,18,19,20,21).
        // If they stay night of 21st, they checkout on 22nd. 
        // If "selesai" means checkout date, then 15->21 is only 6 nights. 
        // The prompt says "menggunakan 7 malam berturut".
        // If I stay 7 nights starting 15th: 15 (night 1), 16 (2), 17 (3), 18 (4), 19 (5), 20 (6), 21 (7). Checkout is 22nd.
        // Maybe user counts days, not nights? "6 hari berikutnya adalah berurut". 1+6 = 7 days.
        // Let's stick to "7 nights" deduction as per request "menggunakan 7 malam berturut" and "kuota malam".
        // Use 7 nights deduction. Check out date will be check_in + 7 days for standard hotel logic, OR check_in + 6 if the user explicitly meant inclusive dates end on 21. 
        // User example: 15 Nov -> 21 Nov. This looks like 7 days inclusive. 
        // I will adhere to "7 nights deducted" so 7 nights stay.
        // If logic is 15-21, that's 7 days.
        // I will set checkout date to check_in + 6 days to match the USER EXAMPLE (15 -> 21). This implies "Staying ON 21st? or Checkout ON 21st?"
        // Usually checkout date is not a stay night.
        // If 15->21 is the range, and 7 nights are used... it's ambiguous.
        // I will assume standard logic: 7 nights quota = 7 nights stay.
        // If user says "selesai 21", maybe they mean the LAST NIGHT is 21st?
        // If last night is 21st, checkout is 22nd. 15 to 22 is 7 nights.
        // I will use addDays(6) to get the "End Date" of the range (inclusive), but for Booking Record, usually we store check_in and check_out.
        // Validating "15 Nov to 21 Nov" literal interpretation:
        // 21 - 15 = 6. 
        // If user explicitly said "7 malam", then 15->21 is WRONG for 7 nights.
        // However, I must follow "misal book tgl 15 ... selesai 21".
        // I will implement CheckOut = CheckIn + 6 days. And deduct 7 nights? No, that would be weird.
        // Deduct 7 from quota. Use range 15->21. This counts as "one week block".

        $checkOut = $checkIn->copy()->addDays(6); // Matched User Example (15 -> 21)

        // Create Booking
        \App\Models\Booking::create([
            'user_id' => $user->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'status' => 'confirmed', // Auto confirm for now as per "langsung book"
            'notes' => 'Fixed 7-day booking'
        ]);

        // Deduct Quota
        $user->memberProfile->decrement('total_night_left', 7);

        return back()->with('success', 'Booking successful! 7 nights deducted from your quota.');
    }
}
