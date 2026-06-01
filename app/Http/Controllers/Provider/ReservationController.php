<?php

namespace App\Http\Controllers\Provider;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $reservationService) {}

    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $reservations = Reservation::with(['client', 'service.category'])
            ->where('provider_id', $user->id)
            ->latest()
            ->paginate(10);

        $stats = [
            'pending'   => Reservation::where('provider_id', $user->id)->where('status', 'pending')->count(),
            'confirmed' => Reservation::where('provider_id', $user->id)->where('status', 'confirmed')->count(),
            'completed' => Reservation::where('provider_id', $user->id)->where('status', 'completed')->count(),
            'cancelled' => Reservation::where('provider_id', $user->id)->where('status', 'cancelled')->count(),
        ];

        return view('provider.reservations.index', compact('reservations', 'stats'));
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        if ($reservation->provider_id !== Auth::id()) abort(403);

        $request->validate([
            'status' => ['required', 'in:accepted,rejected,completed,cancelled'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $data = ['status' => $request->status];

        if ($request->status === 'accepted') {
            $data['confirmed_at'] = now();
        } elseif (in_array($request->status, ['cancelled', 'rejected'])) {
            $data['cancellation_reason'] = $request->reason;
            $data['cancelled_at']        = now();
        } elseif ($request->status === 'completed') {
            $data['completed_at'] = now();
        }

        $reservation->update($data);

        $messages = [
            'accepted'  => '✅ Your reservation has been accepted!',
            'rejected'  => '❌ Your reservation was rejected.',
            'completed' => '🎉 Your event has been marked as completed!',
            'cancelled' => '⚠️ Your reservation was cancelled.',
        ];

        NotificationHelper::send(
            $reservation->client_id,
            'reservation_' . $request->status,
            $messages[$request->status],
            [
                'reservation_id' => $reservation->id,
                'ref_code'       => $reservation->ref_code,
            ]
        );

        return redirect()->back()
            ->with('success', 'Reservation status updated to ' . $request->status);
    }
}