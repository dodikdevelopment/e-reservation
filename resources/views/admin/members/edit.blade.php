@extends('layouts.app-terra')

@section('title', 'Edit Member')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Edit Member</h1>
        <p class="text-gray-500 text-sm md:text-base">Update member details</p>
    </div>
</div>

<div class="bg-white rounded-card border border-gray-100 shadow-sm p-6 max-w-2xl">
    <form action="{{ route('admin.members.update', $member->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <!-- Account Info -->
            <h3 class="text-lg font-semibold text-foreground border-b pb-2">Account Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username/Name</label>
                    <input type="text" name="name" value="{{ old('name', $member->name) }}" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $member->email) }}" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
                </div>
            </div>

            <!-- Profile Info -->
            <h3 class="text-lg font-semibold text-foreground border-b pb-2 pt-4">Membership Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $member->memberProfile->full_name ?? '') }}" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Membership Level</label>
                    <select name="membership_level" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary">
                        <option value="Bronze" {{ (old('membership_level', $member->memberProfile->membership_level ?? '') == 'Bronze') ? 'selected' : '' }}>Bronze</option>
                        <option value="Gold" {{ (old('membership_level', $member->memberProfile->membership_level ?? '') == 'Gold') ? 'selected' : '' }}>Gold</option>
                        <option value="Platinum" {{ (old('membership_level', $member->memberProfile->membership_level ?? '') == 'Platinum') ? 'selected' : '' }}>Platinum</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Booking Scheme</label>
                    <select name="booking_scheme" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                        <option value="Floating Week" {{ (old('booking_scheme', $member->memberProfile->booking_scheme ?? '') == 'Floating Week') ? 'selected' : '' }}>Floating Week</option>
                        <option value="Fixed Week" {{ (old('booking_scheme', $member->memberProfile->booking_scheme ?? '') == 'Fixed Week') ? 'selected' : '' }}>Fixed Week</option>
                        <option value="Full Flex" {{ (old('booking_scheme', $member->memberProfile->booking_scheme ?? '') == 'Full Flex') ? 'selected' : '' }}>Full Flex</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit Name</label>
                    <input type="text" name="unit_name" value="{{ old('unit_name', $member->memberProfile->unit_name ?? 'Sunflower') }}" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Nights Left</label>
                    <input type="number" name="total_night_left" value="{{ old('total_night_left', $member->memberProfile->total_night_left ?? 7) }}" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Maintenance Fee</label>
                    <input type="number" name="maintenance_fee" value="{{ old('maintenance_fee', $member->memberProfile->maintenance_fee ?? 600000) }}" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contract Start</label>
                    <input type="date" name="contract_start_date" value="{{ old('contract_start_date', $member->memberProfile->contract_start_date ?? '') }}" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                </div>
            </div>
        </div>

        <div class="mt-8 flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200">
                Update Member
            </button>
            <a href="{{ route('admin.members.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-button font-medium hover:bg-gray-200 transition-all duration-200">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection