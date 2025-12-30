@extends('layouts.app-terra')

@section('title', 'Time Share Details')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Time Share</h1>
        <p class="text-gray-500 text-sm md:text-base">Your property usage and booking details</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-card border border-gray-100 shadow-sm p-6 mb-6">
            <h3 class="text-lg font-bold text-foreground mb-6">Ownership Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-8 gap-x-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="home" class="w-6 h-6 text-orange-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Unit Name</p>
                        <p class="text-lg font-bold text-foreground">{{ $user->memberProfile->unit_name ?? 'Sunflower' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="crown" class="w-6 h-6 text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Membership Level</p>
                        <p class="text-lg font-bold text-foreground">{{ $user->memberProfile->membership_level ?? 'Bronze' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-lg bg-teal-100 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="calendar-check" class="w-6 h-6 text-teal-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Booking Scheme</p>
                        <p class="text-lg font-bold text-foreground">{{ $user->memberProfile->booking_scheme ?? 'Floating Week' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="moon" class="w-6 h-6 text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Nights Left (This Year)</p>
                        <p class="text-3xl font-extrabold text-foreground">{{ $user->memberProfile->total_night_left }}</p>
                        <p class="text-xs text-green-600 font-medium">Reset on Jan 1st</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- NEW BOOKING SECTION -->
        <div class="bg-white rounded-card border border-gray-100 shadow-sm p-6 mb-6">
            <h3 class="text-lg font-bold text-foreground mb-4">Book Your Stay</h3>
            <p class="text-sm text-gray-500 mb-6">Select your start date. Bookings are for 7 consecutive nights.</p>

            <form action="{{ route('member.timeshare.book') }}" method="POST" class="flex flex-col md:flex-row gap-4 items-end">
                @csrf
                <div class="flex-1 w-full">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Check-in Date</label>
                    <input type="date" name="check_in_date" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary" required min="{{ date('Y-m-d') }}">
                </div>
                <button type="submit" class="w-full md:w-auto px-6 py-2 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-colors">
                    Book Now (7 Nights)
                </button>
            </form>
        </div>

        <div class="bg-white rounded-card border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-bold text-foreground">Booking History</h3>
            </div>
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Check In</th>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Check Out</th>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($user->bookings as $booking)
                    <tr>
                        <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium 
                                {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-gray-500 text-sm">No booking history found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="lg:col-span-1">
        <div class="bg-primary/5 border border-primary/20 rounded-card p-6">
            <h3 class="text-lg font-bold text-primary mb-2">Sell Your Nights</h3>
            <p class="text-sm text-gray-600 mb-4">
                You can sell your unused nights to other members or public. Earn profit share from your property.
            </p>
            <form action="{{ route('member.timeshare.market') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Member to Transfer To</label>
                    <select name="receiver_id" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary" required>
                        <option value="">-- Choose Member --</option>
                        @foreach($otherMembers as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Number of Nights</label>
                    <input type="number" name="nights_count" min="1" max="{{ $user->memberProfile->total_night_left ?? 0 }}" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                    <textarea name="notes" rows="2" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary"></textarea>
                </div>

                <button type="submit" onclick="return confirm('Are you sure you want to transfer these nights?')" class="w-full py-3 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200">
                    Transfer Nights
                </button>
            </form>
        </div>
    </div>
</div>
@endsection