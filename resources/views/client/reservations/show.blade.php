@extends('layouts.app')
@section('title', 'Reservation #' . $reservation->ref_code)

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('client.reservations.index') }}"
           class="text-sm text-gray-400 hover:text-white transition">
            ← My Reservations
        </a>
        <span class="font-mono text-sm text-gray-500">{{ $reservation->ref_code }}</span>
    </div>

    {{-- Status banner --}}
    @php
        $statusConfig = [
            'pending'   => ['bg' => 'rgba(249,115,22,0.15)',  'color' => '#F97316', 'icon' => '⏳', 'label' => 'Awaiting Provider Response'],
            'accepted'  => ['bg' => 'rgba(16,185,129,0.15)',  'color' => '#10b981', 'icon' => '✅', 'label' => 'Reservation Accepted'],
            'confirmed' => ['bg' => 'rgba(168,85,247,0.15)',  'color' => '#A855F7', 'icon' => '🎯', 'label' => 'Confirmed & Paid'],
            'completed' => ['bg' => 'rgba(16,185,129,0.15)',  'color' => '#10b981', 'icon' => '🎉', 'label' => 'Event Completed'],
            'cancelled' => ['bg' => 'rgba(107,114,128,0.15)', 'color' => '#6b7280', 'icon' => '❌', 'label' => 'Cancelled'],
            'rejected'  => ['bg' => 'rgba(239,68,68,0.15)',   'color' => '#ef4444', 'icon' => '🚫', 'label' => 'Rejected by Provider'],
        ][$reservation->status];
    @endphp

    <div class="p-4 rounded-2xl mb-6 flex items-center gap-3"
         style="background:{{ $statusConfig['bg'] }}; border:1px solid {{ $statusConfig['color'] }}33">
        <span class="text-2xl">{{ $statusConfig['icon'] }}</span>
        <div>
            <p class="font-bold text-white">{{ $statusConfig['label'] }}</p>
            <p class="text-xs text-gray-400">
                Last updated {{ $reservation->updated_at->diffForHumans() }}
            </p>
        </div>
    </div>

    {{-- Service info --}}
    <div class="card p-6 mb-4">
        <h2 class="text-lg font-bold text-white mb-4">Service</h2>
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-xl flex items-center justify-center text-2xl"
                 style="background:rgba(168,85,247,0.1)">
                {{ $reservation->service->category->icon ?? '🎯' }}
            </div>
            <div>
                <h3 class="font-bold text-white">{{ $reservation->service->title }}</h3>
                <p class="text-gray-400 text-sm">
                    {{ $reservation->service->category->name ?? '' }}
                </p>
                <a href="{{ route('provider.show', $reservation->provider->providerProfile->id ?? 0) }}"
                   class="text-xs text-purple-400 hover:text-purple-300 transition">
                    by {{ $reservation->provider->providerProfile->business_name ?? $reservation->provider->name }}
                </a>
            </div>
        </div>
    </div>

    {{-- Event details --}}
    <div class="card p-6 mb-4">
        <h2 class="text-lg font-bold text-white mb-4">Event Details</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Date & Time</p>
                <p class="text-white font-semibold mt-1">
                    {{ $reservation->event_date->format('l, d M Y') }}<br>
                    <span class="text-gray-400 text-sm">
                        {{ $reservation->event_date->format('H:i') }}
                    </span>
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Address</p>
                <p class="text-white font-semibold mt-1">{{ $reservation->event_address }}</p>
            </div>
            @if($reservation->guest_count)
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Guests</p>
                <p class="text-white font-semibold mt-1">{{ $reservation->guest_count }}</p>
            </div>
            @endif
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Payment Method</p>
                <p class="text-white font-semibold mt-1 capitalize">
                    {{ str_replace('_', ' ', $reservation->payment_method) }}
                </p>
            </div>
        </div>
        @if($reservation->notes)
        <div class="mt-4 pt-4 border-t border-white/5">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Notes</p>
            <p class="text-gray-300 text-sm">{{ $reservation->notes }}</p>
        </div>
        @endif
    </div>

    {{-- Payment --}}
    <div class="card p-6 mb-4">
        <h2 class="text-lg font-bold text-white mb-4">Payment</h2>
        <div class="flex items-center justify-between">
            <span class="text-gray-400">Total Amount</span>
            <span class="text-2xl font-black gradient-text">
                {{ number_format($reservation->total_price, 0) }} MAD
            </span>
        </div>
        @if($reservation->payment)
        <div class="mt-3 pt-3 border-t border-white/5 flex items-center justify-between">
            <span class="text-xs text-gray-500">Payment Status</span>
            <span class="text-xs font-semibold px-2 py-1 rounded-full"
                  style="{{ $reservation->payment->isPaid()
                            ? 'background:rgba(16,185,129,0.15); color:#10b981'
                            : 'background:rgba(249,115,22,0.15); color:#F97316' }}">
                {{ ucfirst($reservation->payment->status) }}
            </span>
        </div>
        @endif
    </div>

    {{-- Cancellation reason --}}
    @if($reservation->cancellation_reason)
    <div class="card p-4 mb-4"
         style="border-color:rgba(239,68,68,0.3)">
        <p class="text-xs text-red-400 font-semibold mb-1">Cancellation Reason</p>
        <p class="text-gray-300 text-sm">{{ $reservation->cancellation_reason }}</p>
    </div>
    @endif

    {{-- Actions --}}
    <div class="flex gap-3 flex-wrap">
        {{-- Pay Now button --}}
    @if(in_array($reservation->status, ['pending', 'accepted']) && !$reservation->payment?->isPaid())
    <a href="{{ route('payment.checkout', $reservation) }}" class="btn-primary">
        💳 Pay Now
    </a>
    @endif

        @if($reservation->status === 'pending')

        <form action="{{ route('client.reservations.destroy', $reservation) }}"
              method="POST"
              onsubmit="return confirm('Cancel this reservation?')">
            @csrf @method('DELETE')
            <button type="submit"
                    class="px-6 py-2.5 rounded-full border border-red-500/30
                           text-red-400 text-sm font-semibold hover:bg-red-500/10 transition">
                ❌ Cancel Reservation
            </button>
        </form>
        @endif

        @if($reservation->status === 'completed' && !$reservation->review)
        <a href="#review-form" class="btn-primary">
            ⭐ Leave a Review
        </a>
        @endif
    </div>

</div>
{{-- Review Form --}}
@if($reservation->status === 'completed' && !$reservation->review)
<div class="card p-6 mt-6" id="review-form">
    <h2 class="text-lg font-bold text-white mb-4">⭐ Leave a Review</h2>

    <form action="{{ route('client.reviews.store', $reservation) }}" method="POST">
        @csrf

        {{-- Star rating --}}
        <div class="mb-5" x-data="{ rating: {{ old('rating', 0) }} }">
            <label class="block text-sm font-medium text-gray-300 mb-3">
                Your Rating <span class="text-red-400">*</span>
            </label>

            <div class="flex gap-2">
                @for($i = 1; $i <= 5; $i++)
                <label class="cursor-pointer">
                    <input type="radio" name="rating" value="{{ $i }}"
                           class="hidden"
                           x-on:change="rating = {{ $i }}"
                           {{ old('rating') == $i ? 'checked' : '' }}>
                    <span class="text-4xl transition-all duration-150 select-none"
                          x-text="rating >= {{ $i }} ? '⭐' : '☆'"
                          x-on:click="rating = {{ $i }}"
                          :style="rating >= {{ $i }} ? 'filter:none' : 'filter:grayscale(1); opacity:0.4'">
                    </span>
                </label>
                @endfor
            </div>

            {{-- Label --}}
            <p class="text-sm mt-2 font-medium"
               x-show="rating > 0"
               x-text="['','😞 Poor','😐 Fair','🙂 Good','😊 Very Good','🤩 Excellent!'][rating]"
               style="color:#A855F7">
            </p>

            @error('rating')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Comment --}}
        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-300 mb-1">
                Your Comment
                <span class="text-gray-500 font-normal">(optional)</span>
            </label>
            <textarea name="comment" rows="4"
                      class="input-field resize-none"
                      placeholder="Share your experience with this provider...">{{ old('comment') }}</textarea>
            @error('comment')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-primary px-8">
            ⭐ Submit Review
        </button>
    </form>
</div>
@endif

{{-- Existing review --}}
@if($reservation->review)
<div class="card p-6 mt-6">
    <h2 class="text-lg font-bold text-white mb-4">Your Review</h2>

    <div class="flex items-center gap-2 mb-3">
        @for($i = 1; $i <= 5; $i++)
            <span class="text-xl">{{ $i <= $reservation->review->rating ? '⭐' : '☆' }}</span>
        @endfor
        <span class="text-gray-400 text-sm ml-1">
            {{ $reservation->review->created_at->format('d M Y') }}
        </span>
    </div>

    @if($reservation->review->comment)
    <p class="text-gray-300 text-sm">{{ $reservation->review->comment }}</p>
    @endif

    @if($reservation->review->provider_reply)
    <div class="mt-4 p-3 rounded-xl"
         style="background:rgba(168,85,247,0.1); border-left:3px solid #A855F7">
        <p class="text-xs text-purple-400 font-semibold mb-1">Provider Reply:</p>
        <p class="text-gray-300 text-sm">{{ $reservation->review->provider_reply }}</p>
    </div>
    @endif
</div>
@endif
@endsection