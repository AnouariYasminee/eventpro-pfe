@extends('layouts.app')
@section('title', 'Provider Dashboard')

@section('content')
<div class="max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">
            Provider Dashboard <span class="gradient-text">🎯</span>
        </h1>
        <p class="text-gray-400 mt-1">
            Welcome, {{ auth()->user()->name }} — manage your services and bookings
        </p>

        {{-- Status badge --}}
        @php
            /** @var \App\Models\User $user */
            $user    = auth()->user();
            $profile = $user->providerProfile;
            $status  = $profile?->status ?? 'pending';
            $statusConfig = [
                'pending'  => ['bg' => 'rgba(247,151,30,0.15)',  'color' => '#F97316', 'icon' => '⏳', 'label' => 'Pending Verification'],
                'verified' => ['bg' => 'rgba(16,185,129,0.15)',  'color' => '#10b981', 'icon' => '✅', 'label' => 'Verified Provider'],
                'rejected' => ['bg' => 'rgba(239,68,68,0.15)',   'color' => '#ef4444', 'icon' => '❌', 'label' => 'Verification Rejected'],
            ];
            $s = $statusConfig[$status];
        @endphp
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full
                    text-xs font-semibold mt-3"
             style="background:{{ $s['bg'] }}; color:{{ $s['color'] }}">
            {{ $s['icon'] }} {{ $s['label'] }}
        </div>
    </div>

    {{-- Pending notice --}}
    @if($status === 'pending')
    <div class="mb-6 p-4 rounded-2xl flex items-start gap-3"
         style="background:rgba(247,151,30,0.1); border:1px solid rgba(247,151,30,0.3)">
        <span class="text-2xl">⏳</span>
        <div>
            <p class="font-semibold text-white text-sm">Account under review</p>
            <p class="text-gray-400 text-xs mt-0.5">
                Complete your profile and upload verification documents.
                Our team will verify your account within 24–48 hours.
            </p>
            <a href="{{ route('provider.profile.edit') }}"
               class="inline-block mt-2 text-xs font-semibold"
               style="color:#F97316">
                Complete Profile →
            </a>
        </div>
    </div>
    @endif

 {{-- Stats --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
    <div class="card p-5">
        <p class="text-gray-400 text-xs uppercase tracking-wide">Services</p>
        <p class="text-2xl font-black mt-1" style="color:#A855F7">{{ $totalServices }}</p>
    </div>
    <div class="card p-5">
        <p class="text-gray-400 text-xs uppercase tracking-wide">Reservations</p>
        <p class="text-2xl font-black mt-1" style="color:#EC4899">{{ $totalReservations }}</p>
    </div>
    <div class="card p-5">
        <p class="text-gray-400 text-xs uppercase tracking-wide">Rating</p>
        <p class="text-2xl font-black mt-1" style="color:#F97316">
            {{ $reviewCount > 0 ? number_format($ratingAvg, 1) . '★' : '—' }}
        </p>
    </div>
    <div class="card p-5">
        <p class="text-gray-400 text-xs uppercase tracking-wide">Revenue</p>
        <p class="text-2xl font-black mt-1" style="color:#10b981">
            {{ number_format($revenue, 0) }} MAD
        </p>
    </div>
</div>

    {{-- Quick actions --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <a href="{{ route('provider.profile.edit') }}"
           class="card flex items-center gap-4 p-5
                  hover:border-purple-500/40 transition">
            <span class="text-2xl">👤</span>
            <div>
                <p class="font-bold text-white text-sm">Complete Profile</p>
                <p class="text-gray-500 text-xs">Add bio, photos, documents</p>
            </div>
        </a>

        @if($status === 'verified')
        <a href="{{ route('provider.services.create') }}"
           class="btn-primary justify-start gap-4 p-5 rounded-2xl">
            <span class="text-2xl">➕</span>
            <div class="text-left">
                <p class="font-bold text-sm">Add Service</p>
                <p class="text-white/70 text-xs">Create a new offering</p>
            </div>
        </a>
        <a href="{{ route('provider.publications.create') }}"
           class="card flex items-center gap-4 p-5
                  hover:border-purple-500/40 transition">
            <span class="text-2xl">📸</span>
            <div>
                <p class="font-bold text-white text-sm">New Publication</p>
                <p class="text-gray-500 text-xs">Share your work</p>
            </div>
        </a>
        @else
        <div class="card flex items-center gap-4 p-5 opacity-40 cursor-not-allowed">
            <span class="text-2xl">➕</span>
            <div>
                <p class="font-bold text-white text-sm">Add Service</p>
                <p class="text-gray-500 text-xs">Available after verification</p>
            </div>
        </div>
        <div class="card flex items-center gap-4 p-5 opacity-40 cursor-not-allowed">
            <span class="text-2xl">📸</span>
            <div>
                <p class="font-bold text-white text-sm">New Publication</p>
                <p class="text-gray-500 text-xs">Available after verification</p>
            </div>
        </div>
        @endif
    </div>

    {{-- Recent activity --}}
    <div class="card p-6">
        <h2 class="text-lg font-bold text-white mb-4">Recent Reservations</h2>
        <div class="text-center py-12 text-gray-500">
            <span class="text-4xl block mb-3">📭</span>
            <p class="text-sm">No reservations yet.</p>
            @if($status === 'pending')
                <p class="text-xs mt-2" style="color:#F97316">
                    Complete verification to start receiving bookings
                </p>
            @endif
        </div>
    </div>

</div>
@endsection