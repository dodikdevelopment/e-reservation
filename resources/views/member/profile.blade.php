@extends('layouts.app-terra')

@section('title', 'Member Profile')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">My Profile</h1>
        <p class="text-gray-500 text-sm md:text-base">Manage your personal information and documents</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Member Card Visualization -->
    <div class="lg:col-span-1">
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-[20px] p-6 text-white shadow-xl relative overflow-hidden h-[400px] flex flex-col justify-between">
            <div class="absolute top-0 right-0 p-4 opacity-10">
                <i data-lucide="palm-tree" class="w-32 h-32"></i>
            </div>

            <div class="flex items-start justify-between relative z-10">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center border-2 border-white/30">
                    @if($user->memberProfile->photo_path)
                    <img src="{{ Storage::url($user->memberProfile->photo_path) }}" alt="Profile" class="w-full h-full rounded-full object-cover">
                    @else
                    <i data-lucide="user" class="w-8 h-8 text-white"></i>
                    @endif
                </div>
                <div class="text-right">
                    <h3 class="text-xl font-bold tracking-widest uppercase">Bali Hotel</h3>
                    <p class="text-xs text-white/70 tracking-widest">MEMBERSHIP</p>
                </div>
            </div>

            <div class="relative z-10">
                <div class="mb-4">
                    <p class="text-xs text-white/60 mb-1">NAME</p>
                    <p class="text-lg font-semibold tracking-wide">{{ $user->memberProfile->full_name ?? $user->name }}</p>
                </div>
                <div class="flex justify-between">
                    <div>
                        <p class="text-xs text-white/60 mb-1">TYPE</p>
                        <p class="font-medium text-accent-lime">{{ $user->memberProfile->member_type ?? 'STANDARD' }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-white/60 mb-1">JOIN DATE</p>
                        <p class="font-medium">{{ $user->memberProfile->join_date ? \Carbon\Carbon::parse($user->memberProfile->join_date)->format('M Y') : 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 bg-blue-50 border border-blue-100 rounded-lg p-4">
            <h4 class="font-semibold text-blue-800 mb-2 flex items-center gap-2">
                <i data-lucide="info" class="w-4 h-4"></i> Membership Benefits
            </h4>
            <ul class="text-sm text-blue-700 space-y-1 list-disc list-inside">
                <li>Free 7 nights stay per year (Flat).</li>
                <li>Valid for 20 years.</li>
                <li>Transferable nights (Profit Share).</li>
            </ul>
        </div>
    </div>

    <!-- Details Form -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-card border border-gray-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-foreground mb-4 border-b pb-2">Personal Details</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Full Name</label>
                    <p class="text-foreground font-medium text-lg">{{ $user->memberProfile->full_name }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Date of Birth</label>
                    <p class="text-foreground font-medium text-lg">{{ $user->memberProfile->birth_date ? \Carbon\Carbon::parse($user->memberProfile->birth_date)->format('d M Y') : '-' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Email</label>
                    <p class="text-foreground font-medium text-lg">{{ $user->email }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Phone</label>
                    <p class="text-foreground font-medium text-lg">{{ $user->memberProfile->phone ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Nationality</label>
                    <p class="text-foreground font-medium text-lg">{{ $user->memberProfile->nation ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Join Date</label>
                    <p class="text-foreground font-medium text-lg">{{ $user->memberProfile->join_date ? \Carbon\Carbon::parse($user->memberProfile->join_date)->format('d M Y') : '-' }}</p>
                </div>
            </div>

            <h3 class="text-lg font-bold text-foreground mb-4 border-b pb-2 pt-4">Documents</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="border border-dashed border-gray-300 rounded-lg p-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-3">
                        <i data-lucide="file-text" class="w-8 h-8 text-gray-400"></i>
                        <div>
                            <p class="font-medium text-sm text-foreground">KTP / KITAS</p>
                            <p class="text-xs text-gray-500">{{ $user->memberProfile->ktp_path ? 'Uploaded' : 'Not Uploaded' }}</p>
                        </div>
                    </div>
                    @if($user->memberProfile->ktp_path)
                    <a href="#" class="text-primary text-sm font-medium hover:underline">View</a>
                    @endif
                </div>
                <div class="border border-dashed border-gray-300 rounded-lg p-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-3">
                        <i data-lucide="file-globe" class="w-8 h-8 text-gray-400"></i>
                        <div>
                            <p class="font-medium text-sm text-foreground">Passport</p>
                            <p class="text-xs text-gray-500">{{ $user->memberProfile->passport_path ? 'Uploaded' : 'Not Uploaded' }}</p>
                        </div>
                    </div>
                    @if($user->memberProfile->passport_path)
                    <a href="#" class="text-primary text-sm font-medium hover:underline">View</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection