<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $totalReservations = Reservation::where('client_id', $user->id)->count();

        $upcomingEvents = Reservation::where('client_id', $user->id)
            ->whereIn('status', ['accepted', 'confirmed'])
            ->where('event_date', '>', now())
            ->count();

        $reviewsGiven = Review::where('client_id', $user->id)->count();

        $recentReservations = Reservation::with(['service.category', 'provider.providerProfile'])
            ->where('client_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('client.dashboard', compact(
            'totalReservations',
            'upcomingEvents',
            'reviewsGiven',
            'recentReservations'
        ));
    }
}