@extends('layouts.app-terra')

@section('title', 'Admin Dashboard')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Admin Dashboard</h1>
        <p class="text-gray-500 text-sm md:text-base">Welcome back, {{ auth()->user()->name }}</p>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-8">
    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Total Members</h3>
        <div class="bg-white rounded-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-foreground text-4xl font-extrabold mb-1">{{ \App\Models\User::where('role', 'member')->count() }}</p>
                </div>
                <div class="w-16 h-16 bg-blue-200 rounded-icon flex items-center justify-center">
                    <i data-lucide="users" class="w-7 h-7 text-blue-700"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection