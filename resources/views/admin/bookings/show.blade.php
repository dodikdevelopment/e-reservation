@extends('layouts.app-terra')

@section('title', 'Booking Details')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Booking #{{ $booking->id }}</h1>
        <p class="text-gray-500 text-sm md:text-base">Details and payment verification</p>
    </div>
    <div class="flex items-center gap-2 md:gap-3 ml-auto md:ml-0">
        <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-button font-medium hover:bg-gray-200 transition-all duration-200">
            Back to List
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Booking Info -->
    <div class="space-y-6">
        <div class="bg-white rounded-card border border-gray-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-foreground mb-4 border-b pb-2">Guest Information</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Name</span>
                    <span class="font-medium text-foreground">{{ $booking->user->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Email</span>
                    <span class="font-medium text-foreground">{{ $booking->user->email }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-card border border-gray-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-foreground mb-4 border-b pb-2">Room Details</h3>
            <div class="flex items-start gap-4 mb-4">
                @if($booking->room->image)
                <img src="{{ Storage::url($booking->room->image) }}" class="w-24 h-16 object-cover rounded">
                @else
                <div class="w-24 h-16 bg-gray-200 rounded"></div>
                @endif
                <div>
                    <h4 class="font-bold text-foreground">{{ $booking->room->name }}</h4>
                    <p class="text-sm text-gray-500">{{ $booking->room->type }}</p>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Check-in</span>
                    <span class="font-medium text-foreground">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Check-out</span>
                    <span class="font-medium text-foreground">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-gray-100 mt-2">
                    <span class="text-gray-600 font-bold">Total Price</span>
                    <span class="font-bold text-primary text-lg">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-card border border-gray-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-foreground mb-4 border-b pb-2">Booking Status</h3>
            <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary">
                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

                <button type="submit" class="w-full px-4 py-2 bg-primary text-white rounded-button font-medium hover:bg-primary-hover">
                    Update Status
                </button>
            </form>
        </div>
    </div>

    <!-- Payment Info -->
    <div class="space-y-6">
        <div class="bg-white rounded-card border border-gray-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-foreground mb-4 border-b pb-2">Payment Proof</h3>

            @if($booking->payment)
            <div class="mb-4">
                <p class="text-sm text-gray-500 mb-2">Attached Proof:</p>
                <a href="{{ Storage::url($booking->payment->proof_image) }}" target="_blank">
                    <img src="{{ Storage::url($booking->payment->proof_image) }}" class="w-full rounded border border-gray-200 hover:opacity-90 transition-opacity">
                </a>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                <div>
                    <p class="text-gray-500">Bank Name</p>
                    <p class="font-medium text-foreground">{{ $booking->payment->bank_name }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Account Name</p>
                    <p class="font-medium text-foreground">{{ $booking->payment->account_name }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Account Number</p>
                    <p class="font-medium text-foreground">{{ $booking->payment->account_number }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Payment Status</p>
                    <span class="px-2 py-0.5 text-xs font-bold rounded-full inline-block mt-1
                                {{ $booking->payment->status === 'paid' ? 'bg-green-100 text-green-700' : 
                                   ($booking->payment->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') }}">
                        {{ ucfirst($booking->payment->status) }}
                    </span>
                </div>
            </div>

            @if($booking->payment->status === 'pending')
            <div class="flex gap-3">
                <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST" class="flex-1">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="confirmed">
                    <input type="hidden" name="payment_status" value="paid">
                    <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-button font-medium hover:bg-green-700 flex items-center justify-center gap-2">
                        <i data-lucide="check" class="w-4 h-4"></i> Approve Payment
                    </button>
                </form>

                <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST" class="flex-1">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="pending">
                    <input type="hidden" name="payment_status" value="rejected">
                    <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-button font-medium hover:bg-red-700 flex items-center justify-center gap-2" onclick="return confirm('Reject payment?');">
                        <i data-lucide="x" class="w-4 h-4"></i> Reject
                    </button>
                </form>
            </div>
            @endif

            @else
            <div class="py-12 text-center text-gray-500">
                <i data-lucide="image-off" class="w-12 h-12 mx-auto mb-2 text-gray-300"></i>
                <p>No payment proof uploaded yet.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection