<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\MemberController as AdminMember;
use App\Http\Controllers\Member\DashboardController as MemberDashboard;
use App\Http\Controllers\Member\ProfileController;
use App\Http\Controllers\Member\TimeShareController;
use App\Http\Controllers\Member\BillingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Auth Routes (Temporary Manual)
Route::post('/logout', function () {
    auth()->logout();
    return redirect('/');
})->name('logout');

// Guest Route
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    // Basic Login View for testing (User should install Breeze/Jetstream for full auth UI)
    return view('auth.login');
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Illuminate\Support\Facades\Auth::attempt($credentials)) {
        $request->session()->regenerate();

        /** @var \App\Models\User $user */
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('member.dashboard');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
});

// Super Admin Routes
Route::middleware(['auth', \App\Http\Middleware\SuperAdminMiddleware::class])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::resource('admins', \App\Http\Controllers\SuperAdmin\AdminController::class);
    Route::get('transfers', [\App\Http\Controllers\SuperAdmin\NightTransferController::class, 'index'])->name('transfers.index');
});

// Admin Routes
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('members', AdminMember::class);
    Route::resource('rooms', \App\Http\Controllers\Admin\RoomController::class);
    Route::resource('facilities', \App\Http\Controllers\Admin\FacilityController::class);
    Route::put('bookings/{booking}/status', [\App\Http\Controllers\Admin\BookingController::class, 'updateStatus'])->name('bookings.updateStatus');
    Route::resource('bookings', \App\Http\Controllers\Admin\BookingController::class);
});

// Member Routes
Route::middleware(['auth', \App\Http\Middleware\MemberMiddleware::class])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberDashboard::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/timeshare', [TimeShareController::class, 'index'])->name('timeshare');
    Route::post('/timeshare/market', [TimeShareController::class, 'putOnMarket'])->name('timeshare.market');
    Route::post('/timeshare/book', [TimeShareController::class, 'book'])->name('timeshare.book');
    Route::post('/timeshare/claim/{transfer}', [TimeShareController::class, 'claim'])->name('timeshare.claim');
    Route::get('/billing', [BillingController::class, 'index'])->name('billing');

    // Hotel Booking Routes
    Route::post('/bookings', [\App\Http\Controllers\BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings', [\App\Http\Controllers\BookingController::class, 'myBookings'])->name('bookings.index');
    Route::get('/bookings/{booking}/payment', [\App\Http\Controllers\BookingController::class, 'payment'])->name('bookings.payment');
    Route::post('/bookings/{booking}/payment', [\App\Http\Controllers\BookingController::class, 'storePayment'])->name('bookings.payment.store');
});

// Public Room Routes
Route::get('/rooms', [\App\Http\Controllers\BookingController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{room}', [\App\Http\Controllers\BookingController::class, 'show'])->name('rooms.show');
