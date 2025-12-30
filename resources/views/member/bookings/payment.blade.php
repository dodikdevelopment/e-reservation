@extends('layouts.app-terra')

@section('title', 'Payment Upload')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Complete Your Payment</h1>
        <p class="text-gray-500 text-sm md:text-base">Booking ID: #{{ $booking->id }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <!-- Payment Info/Instructions -->
    <div class="bg-gray-50 rounded-card p-6 border border-gray-200">
        <h3 class="text-lg font-bold text-foreground mb-4">Payment Instructions</h3>
        <p class="text-gray-600 mb-4">Please transfer the total amount to the following bank account:</p>

        <div class="bg-white p-4 rounded-lg border border-gray-200 mb-6">
            <p class="text-sm text-gray-500 uppercase tracking-wide mb-1">Bank BCA</p>
            <p class="text-xl font-bold text-foreground tracking-wider mb-1">123 456 7890</p>
            <p class="text-sm text-gray-600">a.n. PT Bali Hotel</p>
        </div>

        <div class="flex justify-between items-center py-3 border-b border-gray-200">
            <span class="text-gray-600">Total Amount</span>
            <span class="text-xl font-bold text-primary">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between items-center py-3 border-b border-gray-200">
            <span class="text-gray-600">Room</span>
            <span class="font-medium text-foreground">{{ $booking->room->name }}</span>
        </div>

        <div class="mt-6 text-sm text-gray-500">
            <p class="mb-2"><i data-lucide="info" class="w-4 h-4 inline mr-1"></i> Important:</p>
            <ul class="list-disc list-inside space-y-1 ml-1">
                <li>Transfer the exact amount.</li>
                <li>Keep your transfer receipt/proof.</li>
                <li>Upload the proof on the right side form.</li>
            </ul>
        </div>
    </div>

    <!-- Upload Form -->
    <div class="bg-white rounded-card border border-gray-100 shadow-sm p-6">
        <h3 class="text-lg font-bold text-foreground mb-4">Upload Payment Proof</h3>

        <form action="{{ route('member.bookings.payment.store', $booking->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Account Holder Name</label>
                    <input type="text" name="account_name" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" placeholder="Your Name" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                    <input type="text" name="bank_name" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" placeholder="e.g. BCA, Mandiri" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                    <input type="text" name="account_number" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" placeholder="Your Account Number" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Transfer Proof (Image)</label>
                    <input type="file" name="proof_image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-hover" required accept="image/*">
                </div>
            </div>

            <button type="submit" class="w-full mt-8 px-6 py-3 bg-primary text-white rounded-button font-bold hover:bg-primary-hover transition-all duration-200">
                Submit Payment
            </button>
        </form>
    </div>
</div>
@endsection