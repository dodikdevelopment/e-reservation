@extends('layouts.app-terra')

@section('title', $room->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Room Info -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-card overflow-hidden border border-gray-100 shadow-sm">
            <div class="aspect-video bg-gray-200 relative">
                @if($room->image)
                <img src="{{ Storage::url($room->image) }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center text-gray-400">
                    <i data-lucide="image" class="w-12 h-12"></i>
                </div>
                @endif
            </div>
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-foreground">{{ $room->name }}</h1>
                        <p class="text-gray-500">{{ $room->type }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-primary">Rp {{ number_format($room->price, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-500">per night</p>
                    </div>
                </div>

                <div class="prose max-w-none text-gray-600 mb-6">
                    <h3 class="text-lg font-bold text-foreground mb-2">Description</h3>
                    <p>{{ $room->description }}</p>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-foreground mb-3">Facilities</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($room->facilities as $facility)
                        <div class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 bg-gray-50">
                            @if($facility->image)
                            <img src="{{ Storage::url($facility->image) }}" class="w-8 h-8 rounded object-cover">
                            @else
                            <div class="w-8 h-8 rounded bg-white flex items-center justify-center text-primary">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            @endif
                            <div>
                                <p class="text-sm font-medium text-foreground">{{ $facility->name }}</p>
                                @if($facility->price > 0)
                                <p class="text-xs text-gray-500">+Rp {{ number_format($facility->price, 0, ',', '.') }}</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-card border border-gray-100 shadow-sm p-6 sticky top-6">
            <h3 class="text-lg font-bold text-foreground mb-4">Book This Room</h3>

            <form action="{{ route('member.bookings.store') }}" method="POST">
                @csrf
                <input type="hidden" name="room_id" value="{{ $room->id }}">

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Check-in Date</label>
                        <input type="date" name="check_in_date" id="check_in" min="{{ date('Y-m-d') }}" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required onchange="calculatePrice()">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Check-out Date</label>
                        <input type="date" name="check_out_date" id="check_out" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required onchange="calculatePrice()">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                        <textarea name="notes" rows="2" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary"></textarea>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-100">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600">Price per night</span>
                        <span class="font-medium text-foreground" id="price_per_night" data-price="{{ $room->price }}">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-gray-600">Total Nights</span>
                        <span class="font-medium text-foreground" id="total_nights">0</span>
                    </div>
                    <div class="flex justify-between items-center text-lg font-bold text-primary pt-4 border-t border-gray-100">
                        <span>Total Price</span>
                        <span id="total_price">Rp 0</span>
                    </div>
                </div>

                <button type="submit" class="w-full mt-6 px-6 py-3 bg-primary text-white rounded-button font-bold hover:bg-primary-hover transition-all duration-200 shadow-lg shadow-primary/30">
                    Book Now
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function calculatePrice() {
        const checkIn = new Date(document.getElementById('check_in').value);
        const checkOut = new Date(document.getElementById('check_out').value);
        const pricePerNight = parseFloat(document.getElementById('price_per_night').getAttribute('data-price'));

        if (checkIn && checkOut && checkOut > checkIn) {
            const timeDiff = Math.abs(checkOut - checkIn);
            const diffDays = Math.ceil(timeDiff / (1000 * 3600 * 24));
            const totalPrice = diffDays * pricePerNight;

            document.getElementById('total_nights').innerText = diffDays;
            document.getElementById('total_price').innerText = 'Rp ' + totalPrice.toLocaleString('id-ID');
        } else {
            document.getElementById('total_nights').innerText = '0';
            document.getElementById('total_price').innerText = 'Rp 0';
        }
    }
</script>
@endsection