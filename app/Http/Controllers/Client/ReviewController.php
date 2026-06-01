<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreReviewRequest;  
use App\Models\Reservation;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Étape 26-27 diagramme 2 : Laisser note + avis
   
public function store(StoreReviewRequest $request, Reservation $reservation)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Vérification : réservation appartient au client
        if ($reservation->client_id !== $user->id) {
            abort(403);
        }

        // Vérification : réservation completed
        if ($reservation->status !== 'completed') {
            return back()->with('error', 'You can only review completed reservations.');
        }

        // Vérification : pas déjà reviewé
        if ($reservation->review()->exists()) {
            return back()->with('error', 'You have already reviewed this reservation.');
        }

        Review::create([
            'reservation_id' => $reservation->id,
            'client_id'      => $user->id,
            'provider_id'    => $reservation->provider_id,
            'rating'         => $request->rating,
            'comment'        => $request->comment,
            'is_visible'     => true,
        ]);

        // Notifier le provider
        try {
            $reservation->provider->notifications()->create([
                'type' => 'new_review',
                'data' => json_encode([
                    'message'    => '⭐ ' . $user->name . ' left you a ' . $request->rating . '-star review!',
                    'rating'     => $request->rating,
                    'reservation_id' => $reservation->id,
                ]),
            ]);
        } catch (\Exception $e) {}

        return redirect()->route('client.reservations.show', $reservation)
            ->with('success', '⭐ Review submitted successfully!');
    }
}