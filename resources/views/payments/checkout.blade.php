@extends('layouts.app')
@section('title', 'Payment — ' . $reservation->ref_code)

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="mb-8">
        <a href="{{ route('client.reservations.show', $reservation) }}"
           class="text-sm text-gray-400 hover:text-white transition">
            ← Back to Reservation
        </a>
        <h1 class="text-3xl font-black text-white mt-2">Payment</h1>
        <p class="text-gray-400 mt-1">Complete your reservation payment</p>
    </div>

    {{-- Order summary --}}
    <div class="card p-6 mb-6">
        <h2 class="text-lg font-bold text-white mb-4">Order Summary</h2>

        <div class="flex items-center gap-4 mb-4 pb-4 border-b border-white/5">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl"
                 style="background:rgba(168,85,247,0.1)">
                {{ $reservation->service->category->icon ?? '🎯' }}
            </div>
            <div class="flex-1">
                <h3 class="font-bold text-white">{{ $reservation->service->title }}</h3>
                <p class="text-gray-400 text-sm">
                    {{ $reservation->event_date->format('d M Y, H:i') }}
                </p>
                <p class="text-gray-500 text-sm">📍 {{ $reservation->event_address }}</p>
            </div>
        </div>

        <div class="space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Service price</span>
                <span class="text-white">{{ number_format($reservation->total_price, 0) }} MAD</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Platform fee</span>
                <span class="text-green-400">Free</span>
            </div>
            <div class="flex justify-between font-bold text-lg pt-2 border-t border-white/5 mt-2">
                <span class="text-white">Total</span>
                <span class="gradient-text text-2xl">
                    {{ number_format($reservation->total_price, 0) }} MAD
                </span>
            </div>
        </div>
    </div>

    {{-- Payment method --}}
    <div class="card p-6 mb-6">
        <h2 class="text-lg font-bold text-white mb-4">Payment Method</h2>

        @php
            $method = $reservation->payment_method;
        @endphp

        @if($method === 'online')
        {{-- Online payment --}}
        <div class="p-4 rounded-xl mb-4"
             style="background:rgba(168,85,247,0.1); border:1px solid rgba(168,85,247,0.3)">
            <div class="flex items-center gap-3 mb-3">
                <span class="text-2xl">💳</span>
                <div>
                    <p class="font-semibold text-white">Online Payment</p>
                    <p class="text-gray-400 text-xs">Secure payment via Stripe</p>
                </div>
            </div>
            <div class="space-y-3">
                <input type="text" placeholder="Card Number"
                       class="input-field" maxlength="19"
                       oninput="formatCard(this)">
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" placeholder="MM/YY"
                           class="input-field" maxlength="5">
                    <input type="text" placeholder="CVV"
                           class="input-field" maxlength="3">
                </div>
                <input type="text" placeholder="Cardholder Name"
                       class="input-field">
            </div>
        </div>

        <form action="{{ route('payment.cash', $reservation) }}" method="POST">
            @csrf
            <button type="submit" class="btn-primary w-full py-4 text-base">
                💳 Pay {{ number_format($reservation->total_price, 0) }} MAD
            </button>
        </form>

        @elseif($method === 'cash')
        {{-- Cash payment --}}
        <div class="p-4 rounded-xl mb-6 text-center"
             style="background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.3)">
            <span class="text-4xl block mb-3">💵</span>
            <h3 class="font-bold text-white mb-2">Cash Payment</h3>
            <p class="text-gray-400 text-sm">
                You have chosen to pay cash at the event.<br>
                Please confirm your reservation below.
            </p>
        </div>

        <form action="{{ route('payment.cash', $reservation) }}" method="POST">
            @csrf
            <button type="submit" class="btn-primary w-full py-4 text-base">
                ✅ Confirm Cash Payment
            </button>
        </form>

        @elseif($method === 'face_to_face')
        {{-- Face to face --}}
        <div class="p-4 rounded-xl mb-6 text-center"
             style="background:rgba(249,115,22,0.1); border:1px solid rgba(249,115,22,0.3)">
            <span class="text-4xl block mb-3">🤝</span>
            <h3 class="font-bold text-white mb-2">Face to Face Payment</h3>
            <p class="text-gray-400 text-sm">
                You will pay the provider when you meet.<br>
                Confirm to lock in your reservation.
            </p>
        </div>

        <form action="{{ route('payment.cash', $reservation) }}" method="POST">
            @csrf
            <button type="submit" class="btn-primary w-full py-4 text-base">
                🤝 Confirm Reservation
            </button>
        </form>
        @endif

    </div>

    {{-- Security note --}}
    <div class="flex items-center gap-2 text-xs text-gray-500 justify-center">
        <span>🔒</span>
        <span>Your payment information is secure and encrypted</span>
    </div>

</div>

<script>
function formatCard(input) {
    let val = input.value.replace(/\D/g, '').substring(0, 16);
    input.value = val.replace(/(.{4})/g, '$1 ').trim();
}
</script>
@endsection