<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService)
    {
    }

    // Étape 17 : Afficher module paiement
    public function checkout(Reservation $reservation)
    {
        if ($reservation->client_id !== Auth::id()) {
            abort(403);
        }

        if ($reservation->status === 'confirmed') {
            return redirect()
                ->route('client.reservations.show', $reservation)
                ->with('info', 'This reservation is already paid.');
        }

        $payment = $this->paymentService->createPendingPayment($reservation);

        return view('payments.checkout', compact('reservation', 'payment'));
    }

    // Étape 18-19 : Client confirme paiement cash/face-to-face
    public function confirmCash(Request $request, Reservation $reservation)
    {
        if ($reservation->client_id !== Auth::id()) {
            abort(403);
        }

        $payment = $reservation->payment;

        if (! $payment) {
            $payment = $this->paymentService->createPendingPayment($reservation);
        }

        $this->paymentService->markAsPaid($payment);

        $this->notifyClientPaymentPaid($reservation);

        return redirect()
            ->route('client.reservations.show', $reservation)
            ->with('success', '✅ Payment confirmed! Your reservation is now active. Ref: ' . $reservation->ref_code);
    }

    // Provider marque cash comme reçu
    public function providerConfirmCash(Request $request, Reservation $reservation)
    {
        if ($reservation->provider_id !== Auth::id()) {
            abort(403);
        }

        $payment = $reservation->payment
            ?? $this->paymentService->createPendingPayment($reservation);

        $this->paymentService->markAsPaid(
            $payment,
            'CASH-PROVIDER-' . strtoupper(uniqid())
        );

        $this->notifyClientPaymentPaid($reservation);

        return redirect()
            ->back()
            ->with('success', '✅ Cash payment confirmed!');
    }

    // Notification client
    private function notifyClientPaymentPaid(Reservation $reservation): void
    {
        DB::table('notifications')->insert([
            'id'              => Str::uuid()->toString(),
            'type'            => 'payment_paid',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id'   => $reservation->client_id,
            'data'            => json_encode([
                'message'        => '✅ Payment confirmed! Reservation #' . $reservation->ref_code,
                'reservation_id' => $reservation->id,
            ]),
            'read_at'    => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Webhook Stripe placeholder
    public function webhook(Request $request)
    {
        return response('OK', 200);
    }
}