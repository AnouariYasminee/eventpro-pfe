@extends('layouts.app')
@section('title', 'My Dashboard')

@section('content')
<div class="max-w-5xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">
            Welcome back, <span class="gradient-text">{{ auth()->user()->name }}</span> 👋
        </h1>
        <p class="text-gray-400 mt-1">Manage your reservations and discover new services</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="card p-5">
            <p class="text-gray-400 text-sm">Total Reservations</p>
            <p class="text-3xl font-black mt-1" style="color:#A855F7">
                {{ $totalReservations }}
            </p>
        </div>
        <div class="card p-5">
            <p class="text-gray-400 text-sm">Upcoming Events</p>
            <p class="text-3xl font-black mt-1" style="color:#EC4899">
                {{ $upcomingEvents }}
            </p>
        </div>
        <div class="card p-5">
            <p class="text-gray-400 text-sm">Reviews Given</p>
            <p class="text-3xl font-black mt-1" style="color:#F97316">
                {{ $reviewsGiven }}
            </p>
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
        <a href="{{ route('search') }}"
           style="background:linear-gradient(135deg,rgba(124,58,237,0.3),rgba(236,72,153,0.2));
                  border:1px solid rgba(168,85,247,0.3);"
           class="flex items-center gap-4 rounded-2xl p-5 transition hover:scale-105">
            <span class="text-3xl">🔍</span>
            <div>
                <p class="font-bold text-white">Find a Provider</p>
                <p class="text-sm text-gray-400">Search photographers, DJs, caterers...</p>
            </div>
        </a>
        <a href="{{ route('feed') }}"
           class="card flex items-center gap-4 p-5 transition hover:scale-105
                  hover:border-purple-500/40">
            <span class="text-3xl">✨</span>
            <div>
                <p class="font-bold text-white">Explore Feed</p>
                <p class="text-sm text-gray-400">Discover the latest services</p>
            </div>
        </a>
    </div>

    {{-- Recent reservations --}}
    <div class="card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-white">Recent Reservations</h2>
            <a href="{{ route('client.reservations.index') }}"
               class="text-xs" style="color:#A855F7">View all →</a>
        </div>

        @if($recentReservations->count() > 0)
        <div class="space-y-3">
            @foreach($recentReservations as $res)
            @php
                $statusConfig = [
                    'pending'   => ['color' => '#F97316', 'icon' => '⏳'],
                    'accepted'  => ['color' => '#10b981', 'icon' => '✅'],
                    'confirmed' => ['color' => '#A855F7', 'icon' => '🎯'],
                    'completed' => ['color' => '#10b981', 'icon' => '🎉'],
                    'cancelled' => ['color' => '#6b7280', 'icon' => '❌'],
                    'rejected'  => ['color' => '#ef4444', 'icon' => '🚫'],
                ][$res->status] ?? ['color' => '#6b7280', 'icon' => '?'];
            @endphp
            <a href="{{ route('client.reservations.show', $res) }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 transition">
                <span class="text-2xl">
                    {{ $res->service->category->icon ?? '🎯' }}
                </span>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-medium truncate">
                        {{ $res->service->title }}
                    </p>
                    <p class="text-gray-500 text-xs">
                        {{ $res->event_date->format('d M Y') }}
                        · {{ $res->provider->providerProfile->business_name ?? $res->provider->name }}
                    </p>
                </div>
                <span class="text-xs font-semibold flex-shrink-0"
                      style="color:{{ $statusConfig['color'] }}">
                    {{ $statusConfig['icon'] }} {{ ucfirst($res->status) }}
                </span>
            </a>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 text-gray-500">
            <span class="text-4xl block mb-3">📅</span>
            <p>No reservations yet.</p>
            <a href="{{ route('search') }}"
               class="inline-block mt-3 text-sm" style="color:#A855F7">
                Book your first service →
            </a>
        </div>
        @endif
    </div>

</div>
@endsection