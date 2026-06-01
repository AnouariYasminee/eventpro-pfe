<?php

namespace App\Observers;

use App\Models\Review;

class ReviewObserver
{
    // Étape 28 diagramme 2 : Mettre à jour note prestataire
    public function created(Review $review): void
    {
        $this->updateProviderRating($review);
    }

    public function updated(Review $review): void
    {
        $this->updateProviderRating($review);
    }

    public function deleted(Review $review): void
    {
        $this->updateProviderRating($review);
    }

    private function updateProviderRating(Review $review): void
    {
        $provider = $review->provider->providerProfile;

        if (! $provider) return;

        $stats = \App\Models\Review::where('provider_id', $review->provider_id)
            ->where('is_visible', true)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')
            ->first();

        $provider->update([
            'rating_avg'   => round($stats->avg_rating ?? 0, 2),
            'review_count' => $stats->total ?? 0,
        ]);
    }
}