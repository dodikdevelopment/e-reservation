@extends('layouts.app-terra')

@section('title', 'Member Dashboard')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">My Dashboard</h1>
        <p class="text-gray-500 text-sm md:text-base">Welcome back, {{ auth()->user()->name }}</p>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-8">
    <!-- Nights Left Card -->
    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Nights Left</h3>
        <div class="bg-white rounded-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-foreground text-4xl font-extrabold mb-1">{{ auth()->user()->memberProfile->total_night_left ?? 0 }}</p>
                    <p class="text-green-600 text-sm font-medium">Valid until {{ now()->endOfYear()->format('d M Y') }}</p>
                </div>
                <div class="w-16 h-16 bg-accent-teal rounded-icon flex items-center justify-center">
                    <i data-lucide="moon" class="w-7 h-7 text-foreground"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Membership Status -->
    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Membership</h3>
        <div class="bg-white rounded-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-foreground text-2xl font-extrabold mb-1">{{ auth()->user()->memberProfile->membership_level ?? 'Bronze' }}</p>
                    <p class="text-gray-500 text-sm font-medium">Scheme: {{ auth()->user()->memberProfile->booking_scheme ?? '-' }}</p>
                </div>
                <div class="w-16 h-16 bg-accent-peach rounded-icon flex items-center justify-center">
                    <i data-lucide="crown" class="w-7 h-7 text-foreground"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-gray-400">
                Unit: {{ auth()->user()->memberProfile->unit_name ?? 'Sunflower' }}
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-card border border-gray-100 shadow-sm p-6">
        <h3 class="text-lg font-bold text-foreground mb-4">Quick Actions</h3>
        <div class="space-y-3">
            <a href="{{ route('member.timeshare') }}" class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors flex items-center justify-between">
                <span class="font-medium text-foreground">View Time Share Details</span>
                <i data-lucide="chevron-right" class="w-5 h-5 text-gray-400"></i>
            </a>
            <a href="{{ route('member.profile') }}" class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors flex items-center justify-between">
                <span class="font-medium text-foreground">View Member Card</span>
                <i data-lucide="chevron-right" class="w-5 h-5 text-gray-400"></i>
            </a>
            <a href="{{ route('member.billing') }}" class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors flex items-center justify-between">
                <span class="font-medium text-foreground">Check Billing & Profit</span>
                <i data-lucide="chevron-right" class="w-5 h-5 text-gray-400"></i>
            </a>
        </div>
    </div>
</div>

@if($pendingTransfers->count() > 0)
<div class="mt-8">
    <h3 class="text-lg font-bold text-foreground mb-4">Incoming Night Transfers</h3>
    <div class="bg-white rounded-card border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">From</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nights</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Notes</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($pendingTransfers as $transfer)
                <tr>
                    <td class="px-6 py-4 text-sm font-medium text-foreground">{{ $transfer->sender->name }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-primary">{{ $transfer->nights_count }} Nights</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $transfer->notes ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <form action="{{ route('member.timeshare.claim', $transfer) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-4 py-1.5 rounded-button text-xs font-medium hover:bg-green-700 transition-colors">
                                Claim / Accept
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection