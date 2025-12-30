@extends('layouts.app-terra')

@section('title', 'Manage Bookings')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Manage Bookings</h1>
        <p class="text-gray-500 text-sm md:text-base">Overview of all reservations</p>
    </div>
</div>

<div class="bg-white rounded-card border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">ID</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Guest</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Room</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Dates</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Total</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Payment</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-600">#{{ $booking->id }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-600">
                                {{ substr($booking->user->name, 0, 2) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-foreground">{{ $booking->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $booking->user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->room->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M') }} -
                        {{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 font-medium">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : 
                               ($booking->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($booking->payment)
                        <span class="px-2 py-1 text-xs font-bold rounded-full
                                {{ $booking->payment->status === 'paid' ? 'bg-green-100 text-green-700' : 
                                   ($booking->payment->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') }}">
                            {{ ucfirst($booking->payment->status) }}
                        </span>
                        @else
                        <span class="text-xs text-gray-500 italic">No proof</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.bookings.show', $booking->id) }}" class="inline-flex items-center gap-1 text-primary hover:text-primary-hover font-medium text-sm">
                            View <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                        No bookings found.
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