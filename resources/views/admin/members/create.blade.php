@extends('layouts.app-terra')

@section('title', 'Add New Member')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Add New Member</h1>
        <p class="text-gray-500 text-sm md:text-base">Register a new member to Bali Hotel</p>
    </div>
</div>

<div class="bg-white rounded-card border border-gray-100 shadow-sm p-6 max-w-2xl">
    <form action="{{ route('admin.members.store') }}" method="POST">
        @csrf

        <div class="space-y-4">
            <!-- Account Info -->
            <h3 class="text-lg font-semibold text-foreground border-b pb-2">Account Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username/Name</label>
                    <input type="text" name="name" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
                </div>
            </div>

            <!-- Profile Info -->
            <h3 class="text-lg font-semibold text-foreground border-b pb-2 pt-4">Membership Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="full_name" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Membership Level</label>
                    <select name="membership_level" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary">
                        <option value="Bronze">Bronze</option>
                        <option value="Gold">Gold</option>
                        <option value="Platinum">Platinum</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Booking Scheme</label>
                    <select name="booking_scheme" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                        <option value="Floating Week">Floating Week</option>
                        <option value="Fixed Week">Fixed Week</option>
                        <option value="Full Flex">Full Flex</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit Name</label>
                    <input type="text" name="unit_name" value="Sunflower" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contract Start Date</label>
                    <input type="date" name="contract_start_date" value="{{ date('Y-m-d') }}" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Maintenance Fee</label>
                    <input type="number" name="maintenance_fee" value="600000" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                </div>
            </div>
        </div>

        <div class="mt-8 flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200">
                Create Member
            </button>
            <a href="{{ route('admin.members.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-button font-medium hover:bg-gray-200 transition-all duration-200">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection