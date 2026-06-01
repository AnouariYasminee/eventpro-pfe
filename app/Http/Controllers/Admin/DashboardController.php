<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Publication;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\User;
use App\Models\ProviderProfile;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Stats globales ────────────────────────────────
        $stats = [
            'total_users'     => User::count(),
            'total_clients'   => User::where('role', 'client')->count(),
            'total_providers' => User::where('role', 'provider')->count(),
            'pending_providers' => ProviderProfile::where('status', 'pending')->count(),
            'total_reservations' => Reservation::count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'completed_reservations' => Reservation::where('status', 'completed')->count(),
            'total_revenue'   => Payment::where('status', 'paid')->sum('amount'),
            'pending_moderation' => Publication::whereIn('status', ['pending', 'flagged'])->count(),
            'total_reviews'   => Review::count(),
            'avg_rating'      => round(Review::avg('rating'), 1),
        ];

        // ── Dernières inscriptions ─────────────────────────
        $recentUsers = User::latest()->take(5)->get();

        // ── Dernières réservations ─────────────────────────
        $recentReservations = Reservation::with(['client', 'provider.providerProfile', 'service'])
            ->latest()->take(5)->get();

        // ── Derniers paiements ─────────────────────────────
        $recentPayments = Payment::with(['reservation.client', 'reservation.service'])
            ->where('status', 'paid')
            ->latest()->take(5)->get();

        // ── Publications flagged ───────────────────────────
        $flaggedPublications = Publication::with(['provider.user'])
            ->whereIn('status', ['pending', 'flagged'])
            ->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentUsers',
            'recentReservations',
            'recentPayments',
            'flaggedPublications'
        ));
    }
}