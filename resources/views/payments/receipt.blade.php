@extends('layouts.app')
@section('title', 'Payment Confirmed')

@section('content')
<div class="max-w-2xl mx-auto">

    {{-- Success animation --}}
    <div class="text-center py-12">
        <div class="w-24 h-24 rounded-full flex items-center justify-center text-5xl
                    mx-auto mb-6"
             style="background:linear-gradient(135deg,rgba(16,185,129,0.3),rgba(16,185,129,0.1));
                    border:2px solid rgba(16,185,129,0.5)">
            ✅
        </div>
        <h1 class="text-3xl font-black text-white mb-2">Payment Confirmed!</h1>
        <p class="text-gray-400">Your reservation has been successfully confirmed.</p>
    </div>

    {{-- Receipt card --}}
    <div class="card p-6 mb-6">
        <div class="flex items-center justify-between mb-4 pb-4 border-b border-white/5">
            <h2 class="text-lg font-bold text-white">Receipt</h2>
            <span class="font-mono text-sm gradient-text">{{ $reservation->ref_code }}</span>
        </div>

        <div class="space-y-3">
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Service</span>
                <span class="text-white">{{ $reservation->service->title }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Provider</span>
                <span class="text-white">
                    {{ $reservation->provider->providerProfile->business_name ?? '' }}
                </span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Date</span>
                <span class="text-white">{{ $reservation->event_date->format('d M Y, H:i') }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Address</span>
                <span class="text-white">{{ $reservation->event_address }}</span>
            </div>
            <div class="flex justify-between font-bold pt-2 border-t border-white/5">
                <span class="text-white">Amount Paid</span>
                <span class="gradient-text text-xl">
                    {{ number_format($reservation->total_price, 0) }} MAD
                </span>
            </div>
        </div>
    </div>

    <div class="flex gap-3 justify-center">
        <a href="{{ route('client.reservations.show', $reservation) }}"
           class="btn-outline">
            View Reservation
        </a>
        <a href="{{ route('client.dashboard') }}" class="btn-primary">
            Go to Dashboard
        </a>
    </div>

</div>
@endsection