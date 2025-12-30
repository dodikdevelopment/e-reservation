@extends('layouts.app-terra')

@section('title', 'Night Transfer Reports')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-foreground">Night Transfer Reports</h1>
</div>

<div class="bg-white rounded-card shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Date</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Sender</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Receiver</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nights</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Notes</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($transfers as $transfer)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-sm text-gray-500">{{ $transfer->created_at->format('d M Y H:i') }}</td>
                <td class="px-6 py-4 text-sm font-medium text-foreground">
                    {{ $transfer->sender->name }}
                    <span class="text-xs text-gray-400 block">Quota: {{ $transfer->sender->memberProfile->total_night_left }}</span>
                </td>
                <td class="px-6 py-4 text-sm font-medium text-foreground">{{ $transfer->receiver->name }}</td>
                <td class="px-6 py-4 text-sm font-bold text-primary">{{ $transfer->nights_count }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-medium 
                        {{ $transfer->status == 'accepted' ? 'bg-green-100 text-green-800' : 
                           ($transfer->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($transfer->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $transfer->notes ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-500 text-sm">No transfers found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $transfers->links() }}
    </div>
</div>
@endsection