<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ProviderPublicController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ChatController; 

// ── Public ────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/providers/{id}', [ProviderPublicController::class, 'show'])->name('provider.show');
Route::get('/feed', [FeedController::class, 'index'])->name('feed');

// ── Auth (Breeze) ─────────────────────────────────────────
require __DIR__ . '/auth.php';
Route::middleware(['auth', 'verified'])->group(function () {
    // Chat
    Route::get('chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('chat/{user}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('chat/{conversation}/messages', [ChatController::class, 'sendMessage'])->name('chat.send');
});

// ── Redirect /dashboard selon rôle ───────────────────────
use Illuminate\Support\Facades\Auth;

Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    return redirect()->route(match ($user->role) {
        'admin'    => 'admin.dashboard',
        'provider' => 'provider.dashboard',
        default    => 'client.dashboard',
    });
})->name('dashboard');

// ── Client ────────────────────────────────────────────────
Route::prefix('client')
    ->name('client.')
    ->middleware(['auth', 'verified', 'role:client'])
    ->group(base_path('routes/client.php'));

// ── Provider ─────────────────────────────────────────────
Route::prefix('provider')
    ->name('provider.')
    ->middleware(['auth', 'verified', 'role:provider'])
    ->group(base_path('routes/provider.php'));

// ── Admin ────────────────────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(base_path('routes/admin.php'));

// ── Stripe Webhook (no CSRF) ──────────────────────────────
Route::post('stripe/webhook', [PaymentController::class, 'webhook'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('stripe.webhook');
    Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('payment/{reservation}/checkout', [PaymentController::class, 'checkout'])
        ->name('payment.checkout');
    Route::post('payment/{reservation}/cash', [PaymentController::class, 'confirmCash'])
        ->name('payment.cash');
    Route::post('payment/{reservation}/provider-cash', [PaymentController::class, 'providerConfirmCash'])
        ->name('payment.provider.cash');
});
// notification
Route::get('notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
Route::post('notifications/mark-read', [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.markRead');
Route::get('notifications/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('notifications.unread');
Route::get('notifications/recent', [\App\Http\Controllers\NotificationController::class, 'recent'])->name('notifications.recent');