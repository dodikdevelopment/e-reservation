@extends('layouts.app-terra')

@section('title', 'Edit Room')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Edit Room</h1>
        <p class="text-gray-500 text-sm md:text-base">Update room details</p>
    </div>
</div>

<div class="bg-white rounded-card border border-gray-100 shadow-sm p-6 max-w-2xl">
    <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-foreground border-b pb-2">Room Details</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Room Name</label>
                <input type="text" name="name" value="{{ $room->name }}" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select name="type" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
                        <option value="Single" {{ $room->type == 'Single' ? 'selected' : '' }}>Single</option>
                        <option value="Double" {{ $room->type == 'Double' ? 'selected' : '' }}>Double</option>
                        <option value="Suite" {{ $room->type == 'Suite' ? 'selected' : '' }}>Suite</option>
                        <option value="Deluxe" {{ $room->type == 'Deluxe' ? 'selected' : '' }}>Deluxe</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (per night)</label>
                    <input type="number" name="price" value="{{ $room->price }}" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required min="0">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary">{{ $room->description }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
                    <option value="available" {{ $room->status == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="maintenance" {{ $room->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="booked" {{ $room->status == 'booked' ? 'selected' : '' }}>Booked</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Room Image</label>
                @if($room->image)
                <div class="mb-2">
                    <img src="{{ Storage::url($room->image) }}" alt="Current Image" class="w-24 h-16 object-cover rounded">
                </div>
                @endif
                <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-hover">
            </div>

            <div class="pt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Facilities</label>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($facilities as $facility)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="facilities[]" value="{{ $facility->id }}"
                            class="rounded border-gray-300 text-primary focus:ring-primary"
                            {{ $room->facilities->contains($facility->id) ? 'checked' : '' }}>
                        <span class="text-sm text-gray-700">{{ $facility->name }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-8 flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200">
                Update Room
            </button>
            <a href="{{ route('admin.rooms.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-button font-medium hover:bg-gray-200 transition-all duration-200">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection