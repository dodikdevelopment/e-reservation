@extends('layouts.app-terra')

@section('title', 'Billing & Payments')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Billing & Payments</h1>
        <p class="text-gray-500 text-sm md:text-base">Maintenance fees and profit sharing</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-red-50 rounded-card p-6 border border-red-100">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-red-800 font-bold">Outstanding Fees</h3>
            <i data-lucide="alert-circle" class="w-5 h-5 text-red-500"></i>
        </div>
        <p class="text-3xl font-extrabold text-red-900">$0.00</p>
        <p class="text-sm text-red-600 mt-1">No pending payments</p>
    </div>

    <div class="bg-green-50 rounded-card p-6 border border-green-100">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-green-800 font-bold">Total Profit Share</h3>
            <i data-lucide="trending-up" class="w-5 h-5 text-green-500"></i>
        </div>
        <p class="text-3xl font-extrabold text-green-900">$0.00</p>
        <p class="text-sm text-green-600 mt-1">Accumulated earnings</p>
    </div>
</div>

<div class="bg-white rounded-card border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-lg font-bold text-foreground">Transaction History</h3>

        <div class="flex gap-2">
            <button class="px-3 py-1.5 text-xs font-medium bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">All</button>
            <button class="px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-50 rounded-lg">Maintenance</button>
            <button class="px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-50 rounded-lg">Profit</button>
        </div>
    </div>
    <table class="w-full text-left">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Date</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Type</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Description</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Amount</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($user->payments as $payment)
            <tr>
                <td class="px-6 py-4 text-sm">{{ $payment->created_at->format('d M Y') }}</td>
                <td class="px-6 py-4 text-sm font-medium">
                    {{ ucfirst(str_replace('_', ' ', $payment->type)) }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $payment->description ?? '-' }}</td>
                <td class="px-6 py-4 text-sm font-bold {{ $payment->type == 'profit_share' ? 'text-green-600' : 'text-gray-800' }}">
                    {{ $payment->type == 'profit_share' ? '+' : '-' }}${{ number_format($payment->amount, 2) }}
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-medium 
                        {{ $payment->status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-500 text-sm">No transactions yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection