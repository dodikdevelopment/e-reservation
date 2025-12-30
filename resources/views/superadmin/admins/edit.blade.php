@extends('layouts.app-terra')

@section('title', 'Edit Admin')

@section('content')
<div class="mb-6">
    <a href="{{ route('superadmin.admins.index') }}" class="text-gray-500 hover:text-foreground text-sm flex items-center gap-1 mb-2">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to List
    </a>
    <h1 class="text-2xl font-bold text-foreground">Edit Admin</h1>
</div>

<div class="bg-white rounded-card shadow-sm border border-gray-100 p-6 max-w-2xl">
    <form action="{{ route('superadmin.admins.update', $admin->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
            <input type="text" name="name" value="{{ old('name', $admin->name) }}" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary" required>
            @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input type="email" name="email" value="{{ old('email', $admin->email) }}" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary" required>
            @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="border-t border-gray-100 pt-4 mt-4">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Change Password (Optional)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input type="password" name="password" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                    <p class="text-xs text-gray-400 mt-1">Leave blank to keep current password</p>
                    @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-button border border-gray-300 px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('superadmin.admins.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-button font-medium hover:bg-gray-200 transition-colors">Cancel</a>
            <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-button font-medium hover:bg-primary-hover transition-colors">
                Update Admin
            </button>
        </div>
    </form>
</div>
@endsection