<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Provider\DashboardController;
use App\Http\Controllers\Provider\ProfileController;
use App\Http\Controllers\Provider\ServiceController;
use App\Http\Controllers\Provider\PublicationController;
use App\Http\Controllers\Provider\ReservationController;
use App\Http\Controllers\Provider\ReviewController;

// Accessible toujours (même non vérifié)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/pending', fn() => view('provider.pending'))->name('pending');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

// Accessible seulement si vérifié
Route::middleware('provider.verified')->group(function () {
    Route::resource('services', ServiceController::class);
    Route::resource('publications', PublicationController::class);
    Route::get('reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::patch('reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.status');
    Route::post('reviews/{review}/reply', [ReviewController::class, 'reply'])->name('reviews.reply');
    Route::get('reviews', [\App\Http\Controllers\Provider\ReviewController::class, 'index'])->name('reviews.index');
Route::post('reviews/{review}/reply', [\App\Http\Controllers\Provider\ReviewController::class, 'reply'])->name('reviews.reply');
});