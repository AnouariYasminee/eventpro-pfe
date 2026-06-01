<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreReservationRequest;
use App\Models\Reservation;
use App\Models\Service;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $reservationService)
    {
    }

    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $reservations = Reservation::with(['service.category', 'provider'])
            ->where('client_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('client.reservations.index', compact('reservations'));
    }

    public function create()
    {
        $serviceId = request('service');

        $service = $serviceId
            ? Service::with(['provider', 'category'])->findOrFail($serviceId)
            : null;

        return view('client.reservations.create', compact('service'));
    }

    public function store(StoreReservationRequest $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $service = Service::findOrFail($request->service_id);

        $available = $this->reservationService->checkAvailability(
            $service,
            $request->event_date
        );

        if (! $available) {
            return back()
                ->withErrors([
                    'event_date' => 'This service is not available on the selected date.',
                ])
                ->withInput();
        }

        $reservation = $this->reservationService->createReservation(
            $user,
            $request->validated()
        );

        DB::table('notifications')->insert([
            'id'              => Str::uuid()->toString(),
            'type'            => 'new_reservation',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id'   => $reservation->provider_id,
            'data'            => json_encode([
                'message'        => '📅 New reservation from ' . $user->name,
                'reservation_id' => $reservation->id,
                'client_name'    => $user->name,
                'ref_code'       => $reservation->ref_code,
            ]),
            'read_at'    => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('client.reservations.show', $reservation)
            ->with('success', '🎉 Reservation submitted successfully! Reference: ' . $reservation->ref_code);
    }

    public function show(Reservation $reservation)
    {
        if ($reservation->client_id !== Auth::id()) {
            abort(403);
        }

        $reservation->load([
            'service.category',
            'provider.providerProfile',
            'payment',
            'review',
        ]);

        return view('client.reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        if ($reservation->client_id !== Auth::id()) {
            abort(403);
        }

        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Only pending reservations can be edited.');
        }

        return view('client.reservations.edit', compact('reservation'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        if ($reservation->client_id !== Auth::id()) {
            abort(403);
        }

        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Cannot edit this reservation.');
        }

        $reservation->update([
            'notes'         => $request->notes,
            'event_address' => $request->event_address,
        ]);

        return redirect()
            ->route('client.reservations.show', $reservation)
            ->with('success', 'Reservation updated!');
    }

    public function destroy(Reservation $reservation)
    {
        if ($reservation->client_id !== Auth::id()) {
            abort(403);
        }

        $this->reservationService->cancelReservation(
            $reservation,
            'Cancelled by client.'
        );

        return redirect()
            ->route('client.reservations.index')
            ->with('success', 'Reservation cancelled.');
    }
}