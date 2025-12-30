@extends('layouts.app-terra')

@section('title', 'My Bookings')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">My Bookings</h1>
        <p class="text-gray-500 text-sm md:text-base">Manage your hotel reservations</p>
    </div>
    <div class="flex items-center gap-2 md:gap-3 ml-auto md:ml-0">
        <a href="{{ route('rooms.index') }}" class="flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Book a Room</span>
        </a>
    </div>
</div>

<div class="bg-white rounded-card border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">ID</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Room</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Check-in</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Check-out</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Total Price</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-600">#{{ $booking->id }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($booking->room->image)
                            <img src="{{ Storage::url($booking->room->image) }}" class="w-10 h-10 rounded object-cover">
                            @else
                            <div class="w-10 h-10 rounded bg-gray-200"></div>
                            @endif
                            <div>
                                <p class="text-sm font-semibold text-foreground">{{ $booking->room->name }}</p>
                                <p class="text-xs text-gray-500">{{ $booking->room->type }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 font-medium">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : 
                               ($booking->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if($booking->status === 'pending')
                        <a href="{{ route('member.bookings.payment', $booking->id) }}" class="inline-flex items-center gap-1 text-primary hover:text-primary-hover font-medium text-sm">
                            <i data-lucide="credit-card" class="w-4 h-4"></i> Pay Now
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        No bookings found. <a href="{{ route('rooms.index') }}" class="text-primary hover:underline">Book a room now</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $bookings->links() }}
    </div>
</div>
@endsection