<?php

namespace App\Services;

use App\Helpers\NotificationHelper;
use App\Models\Payment;
use App\Models\Reservation;

class PaymentService
{
    // Étape 16 : Préparer transaction
    public function createPendingPayment(Reservation $reservation): Payment
    {
        return Payment::updateOrCreate(
            ['reservation_id' => $reservation->id],
            [
                'user_id'  => $reservation->client_id,
                'amount'   => $reservation->total_price,
                'currency' => 'MAD',
                'status'   => 'pending',
                'method'   => $reservation->payment_method === 'online' ? 'stripe' : 'cash',
            ]
        );
    }

    // Étape 20-21 : Paiement accepté
    public function markAsPaid(Payment $payment, string $transactionId = null): void
    {
        $payment->update([
            'status'         => 'paid',
            'transaction_id' => $transactionId ?? 'CASH-' . strtoupper(uniqid()),
            'paid_at'        => now(),
        ]);

        $payment->reservation->update([
            'status'       => 'confirmed',
            'confirmed_at' => now(),
        ]);

        NotificationHelper::send(
            $payment->reservation->client_id,
            'payment_paid',
            '✅ Payment confirmed! Reservation #' . $payment->reservation->ref_code . ' is now active.',
            ['reservation_id' => $payment->reservation->id]
        );
    }

    // Étape 23-24 : Paiement refusé
    public function markAsFailed(Payment $payment): void
    {
        $payment->update(['status' => 'failed']);

        $payment->reservation->update([
            'status'              => 'cancelled',
            'cancellation_reason' => 'Payment failed.',
            'cancelled_at'        => now(),
        ]);
    }

    public function refund(Payment $payment): void
    {
        $payment->update(['status' => 'refunded']);
        $payment->reservation->update([
            'status'       => 'cancelled',
            'cancelled_at' => now(),
        ]);
    }
}