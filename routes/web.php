<?php

use App\Http\Controllers\Admin\BlockedDateController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\TopicController;
use App\Http\Controllers\Admin\VisitSessionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Public\BookingController;
use App\Http\Controllers\Public\LandingController;
use App\Models\BlockedDate;
use App\Models\Location;
use App\Models\Topic;
use App\Models\VisitSession;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('public.landing');
Route::get('/ajukan', [BookingController::class, 'create'])->name('public.booking.create');
Route::post('/ajukan', [BookingController::class, 'store'])->name('public.booking.store');
Route::get('/cek-status', [BookingController::class, 'track'])->name('public.track');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', function () {
            $counts = [
                'topics' => Topic::count(),
                'locations' => Location::count(),
                'visit_sessions' => VisitSession::count(),
                'blocked_dates' => BlockedDate::count(),
            ];

            return view('admin.dashboard', compact('counts'));
        })->name('dashboard');

        Route::resource('locations', LocationController::class)->except(['show']);
        Route::resource('topics', TopicController::class)->except(['show']);
        Route::resource('visit-sessions', VisitSessionController::class)->except(['show']);
        Route::resource('blocked-dates', BlockedDateController::class)->except(['show']);
    });

Route::prefix('petugas')
    ->name('petugas.')
    ->middleware(['auth', 'role:petugas'])
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('petugas.dashboard');
        })->name('dashboard');
    });
