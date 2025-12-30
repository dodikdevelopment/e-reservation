@extends('layouts.app-terra')

@section('title', 'Our Rooms')

@section('content')
<div class="mb-8">
    <h1 class="text-foreground text-3xl font-bold mb-2">Our Rooms</h1>
    <p class="text-gray-500">Find the perfect room for your stay.</p>
</div>

<!-- Search/Filter -->
<div class="bg-white rounded-card p-4 mb-8 border border-gray-100 shadow-sm">
    <form action="{{ route('rooms.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
        <div class="flex-1 w-full">
            <label class="block text-sm font-medium text-gray-700 mb-1">Check-in Date</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary">
        </div>
        <div class="flex-1 w-full">
            <label class="block text-sm font-medium text-gray-700 mb-1">Check-out Date</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary">
        </div>
        <button type="submit" class="w-full md:w-auto px-6 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200">
            Check Availability
        </button>
    </form>
</div>

<!-- Rooms Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($rooms as $room)
    <div class="bg-white rounded-card overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-200 group">
        <div class="aspect-video bg-gray-200 relative overflow-hidden">
            @if($room->image)
            <img src="{{ Storage::url($room->image) }}" alt="{{ $room->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @else
            <div class="w-full h-full flex items-center justify-center text-gray-400">
                <i data-lucide="image" class="w-12 h-12"></i>
            </div>
            @endif
            <div class="absolute top-2 right-2 px-2 py-1 bg-white/90 rounded text-xs font-bold text-foreground">
                {{ $room->type }}
            </div>
        </div>
        <div class="p-5">
            <h3 class="text-lg font-bold text-foreground mb-2">{{ $room->name }}</h3>
            <p class="text-primary font-bold text-xl mb-4">Rp {{ number_format($room->price, 0, ',', '.') }} <span class="text-sm text-gray-500 font-normal">/ night</span></p>

            <div class="flex flex-wrap gap-2 mb-4">
                @foreach($room->facilities->take(3) as $facility)
                <span class="text-xs px-2 py-1 bg-gray-50 text-gray-600 rounded-full border border-gray-200">{{ $facility->name }}</span>
                @endforeach
                @if($room->facilities->count() > 3)
                <span class="text-xs px-2 py-1 bg-gray-50 text-gray-600 rounded-full border border-gray-200">+{{ $room->facilities->count() - 3 }} more</span>
                @endif
            </div>

            <a href="{{ route('rooms.show', $room->id) }}" class="block w-full text-center px-4 py-2 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200">
                View Details
            </a>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-12 text-gray-500">
        <i data-lucide="search-x" class="w-12 h-12 mx-auto mb-3 text-gray-300"></i>
        <p>No rooms available for the selected criteria.</p>
    </div>
    @endforelse
</div>

<div class="mt-8">
    {{ $rooms->withQueryString()->links() }}
</div>
@endsection