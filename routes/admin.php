<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProviderVerificationController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\CategoryController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('users', UserController::class)->except(['create', 'store']);
Route::patch('users/{user}/ban', [\App\Http\Controllers\Admin\UserController::class, 'ban'])->name('users.ban');
Route::patch('users/{user}/unban', [\App\Http\Controllers\Admin\UserController::class, 'unban'])->name('users.unban');

Route::get('providers/pending', [ProviderVerificationController::class, 'index'])->name('providers.pending');
Route::patch('providers/{provider}/verify', [ProviderVerificationController::class, 'verify'])->name('providers.verify');
Route::patch('providers/{provider}/reject', [ProviderVerificationController::class, 'reject'])->name('providers.reject');

Route::get('moderation', [ModerationController::class, 'index'])->name('moderation.index');
Route::patch('moderation/{publication}/approve', [ModerationController::class, 'approve'])->name('moderation.approve');
Route::patch('moderation/{publication}/reject', [ModerationController::class, 'reject'])->name('moderation.reject');

Route::resource('reports', ReportController::class)->only(['index', 'show', 'update']);
Route::resource('categories', CategoryController::class);