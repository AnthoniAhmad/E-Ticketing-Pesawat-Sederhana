<?php

use App\Http\Controllers\Admin\AdminAirlineController;
use App\Http\Controllers\Admin\AdminPaymentDestinationController;
use App\Http\Controllers\Admin\AdminAirportController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminFlightController;
use App\Http\Controllers\Admin\AdminTransactionController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\FlightController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // Browsing flights (admin & penumpang): admin hanya boleh lihat, tidak booking
    Route::get('/flights', [FlightController::class, 'index'])->name('user.flights.index');
    Route::get('/flights/{flight}', [FlightController::class, 'show'])->name('user.flights.show');

    Route::middleware('passenger')->group(function () {
        Route::get('/bookings/create/{flight}', [BookingController::class, 'create'])->name('user.bookings.create');
        Route::post('/bookings', [BookingController::class, 'store'])->name('user.bookings.store');
        Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('user.bookings.show');
        Route::get('/transactions', [BookingController::class, 'transactions'])->name('user.transactions.index');

        Route::get('/payments/{booking}/upload', [PaymentController::class, 'create'])->name('user.payments.upload');
        Route::post('/payments/{booking}/upload', [PaymentController::class, 'store'])->name('user.payments.store');

        Route::get('/tickets/{booking}/print', [TicketController::class, 'print'])->name('user.tickets.print');
    });

    Route::get('/profile', [ProfileController::class, 'show'])->name('user.profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('user.profile.update');
});

Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('airports', AdminAirportController::class)->except(['show']);
    Route::resource('airlines', AdminAirlineController::class)->except(['show']);
    Route::resource('payment-destinations', AdminPaymentDestinationController::class)->except(['show']);
    Route::resource('flights', AdminFlightController::class)->except(['show']);
    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::post('/users/{user}/toggle', [AdminUserController::class, 'toggleActive'])->name('admin.users.toggle');
    Route::post('/users/{user}/role', [AdminUserController::class, 'setRole'])->name('admin.users.role');

    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('admin.transactions.index');
    Route::get('/transactions/{booking}', [AdminTransactionController::class, 'show'])->name('admin.transactions.show');
    Route::post('/transactions/{booking}/approve', [AdminTransactionController::class, 'approve'])->name('admin.transactions.approve');
    Route::post('/transactions/{booking}/reject', [AdminTransactionController::class, 'reject'])->name('admin.transactions.reject');
});
