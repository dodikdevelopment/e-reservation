@extends('layouts.app-terra')

@section('title', 'Login - Bali Hotel')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[60vh]">
    <div class="bg-white rounded-card shadow-lg p-8 max-w-md w-full border border-gray-100">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="palm-tree" class="w-8 h-8 text-white"></i>
            </div>
            <h1 class="text-2xl font-bold text-foreground">Bali Hotel Login</h1>
            <p class="text-gray-500 text-sm">Sign in to manage your membership</p>
        </div>

        <!-- Since we don't have Breeze installed yet, this is a placeholder form. 
             If you want real auth, run 'composer require laravel/breeze --dev && php artisan breeze:install'
             For now, this assumes standard Laravel Auth routes if they existed. -->

        @if ($errors->any())
        <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-4 text-sm">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required autofocus>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" class="w-full rounded-button border border-gray-300 px-3 py-2 focus:ring-primary focus:border-primary" required>
            </div>
            <button type="submit" class="w-full py-3 bg-primary text-white rounded-button font-bold hover:bg-primary-hover transition-all duration-200">
                Log In
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-gray-400">
            <p>Demo Admin: admin@terraeden.com / password</p>
            <p>Demo Member: member@terraeden.com / password</p>
        </div>
    </div>
</div>
@endsection