<?php

namespace App\Services;

use App\Helpers\NotificationHelper;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReservationService
{
    // Étape 13-15 : Vérifier disponibilité
    public function checkAvailability(Service $service, string $eventDate): bool
    {
        $existing = Reservation::where('service_id', $service->id)
            ->whereDate('event_date', $eventDate)
            ->whereIn('status', ['pending', 'accepted', 'confirmed'])
            ->count();

        return $existing === 0;
    }

    // Étape 12 : Créer réservation
    public function createReservation(User $client, array $data): Reservation
    {
        return DB::transaction(function () use ($client, $data) {
            $service = Service::with('provider')->findOrFail($data['service_id']);

            $eventDateTime = $data['event_date'] . ' ' . $data['event_time'];

            $reservation = Reservation::create([
                'client_id'      => $client->id,
                'provider_id'    => $service->provider->user_id,
                'service_id'     => $service->id,
                'event_date'     => $eventDateTime,
                'event_address'  => $data['event_address'],
                'guest_count'    => $data['guest_count'] ?? null,
                'total_price'    => $service->price ?? 0,
                'status'         => 'pending',
                'payment_method' => $data['payment_method'],
                'notes'          => $data['notes'] ?? null,
            ]);

            // Notifier le provider
            NotificationHelper::send(
                $reservation->provider_id,
                'new_reservation',
                '📅 New reservation from ' . $client->name,
                [
                    'reservation_id' => $reservation->id,
                    'ref_code'       => $reservation->ref_code,
                ]
            );

            return $reservation;
        });
    }

    // Étape 21 : Confirmer réservation
    public function confirmReservation(Reservation $reservation): void
    {
        $reservation->update([
            'status'       => 'confirmed',
            'confirmed_at' => now(),
        ]);
    }

    public function cancelReservation(Reservation $reservation, string $reason = ''): void
    {
        $reservation->update([
            'status'              => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_at'        => now(),
        ]);
    }
}