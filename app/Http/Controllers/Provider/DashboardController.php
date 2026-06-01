<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user    = Auth::user();
        $profile = $user->providerProfile;

        $totalServices     = $profile ? $profile->services()->count() : 0;
        $totalReservations = Reservation::where('provider_id', $user->id)->count();
        $pendingReservations = Reservation::where('provider_id', $user->id)
            ->where('status', 'pending')->count();
        $revenue = Reservation::where('provider_id', $user->id)
            ->where('status', 'completed')
            ->sum('total_price');
        $ratingAvg    = $profile?->rating_avg ?? 0;
        $reviewCount  = $profile?->review_count ?? 0;

        $recentReservations = Reservation::with(['client', 'service'])
            ->where('provider_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('provider.dashboard', compact(
            'profile', 'totalServices', 'totalReservations',
            'pendingReservations', 'revenue', 'ratingAvg',
            'reviewCount', 'recentReservations'
        ));
    }
}