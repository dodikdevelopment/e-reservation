@extends('layouts.app-terra')

@section('title', 'Edit Facility')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Edit Facility</h1>
        <p class="text-gray-500 text-sm md:text-base">Update facility details</p>
    </div>
</div>

<div class="bg-white rounded-card border border-gray-100 shadow-sm p-6 max-w-2xl">
    <form action="{{ route('admin.facilities.update', $facility->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-foreground border-b pb-2">Facility Details</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Facility Name</label>
                <input type="text" name="name" value="{{ $facility->name }}" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                <input type="number" name="price" value="{{ $facility->price }}" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required min="0">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary">{{ $facility->description }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Facility Image</label>
                @if($facility->image)
                <div class="mb-2">
                    <img src="{{ Storage::url($facility->image) }}" alt="Current Image" class="w-24 h-16 object-cover rounded">
                </div>
                @endif
                <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-hover">
            </div>
        </div>

        <div class="mt-8 flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200">
                Update Facility
            </button>
            <a href="{{ route('admin.facilities.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-button font-medium hover:bg-gray-200 transition-all duration-200">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection