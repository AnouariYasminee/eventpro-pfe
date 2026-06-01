<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function view(User $user, Reservation $reservation): bool
    {
        return $user->id === $reservation->client_id ||
               $user->id === $reservation->provider_id ||
               $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isClient();
    }

    public function update(User $user, Reservation $reservation): bool
    {
        return $user->id === $reservation->client_id &&
               $reservation->status === 'pending';
    }

    public function delete(User $user, Reservation $reservation): bool
    {
        return $user->id === $reservation->client_id &&
               in_array($reservation->status, ['pending']);
    }
}