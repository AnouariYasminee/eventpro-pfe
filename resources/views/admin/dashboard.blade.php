@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">Admin Dashboard 🛡️</h1>
        <p class="text-gray-400 mt-1">Platform overview and management</p>
    </div>

    {{-- KPI Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        @foreach([
            ['label' => 'Total Users',    'value' => $stats['total_users'],           'color' => '#A855F7', 'icon' => '👥'],
            ['label' => 'Providers',      'value' => $stats['total_providers'],        'color' => '#EC4899', 'icon' => '🎯'],
            ['label' => 'Reservations',   'value' => $stats['total_reservations'],     'color' => '#F97316', 'icon' => '📅'],
            ['label' => 'Revenue (MAD)',  'value' => number_format($stats['total_revenue'], 0), 'color' => '#10b981', 'icon' => '💰'],
        ] as $kpi)
        <div class="card p-5">
            <div class="flex items-center justify-between mb-2">
                <p class="text-gray-400 text-xs uppercase tracking-wide">{{ $kpi['label'] }}</p>
                <span class="text-xl">{{ $kpi['icon'] }}</span>
            </div>
            <p class="text-3xl font-black" style="color:{{ $kpi['color'] }}">
                {{ $kpi['value'] }}
            </p>
        </div>
        @endforeach
    </div>

    {{-- Alerts --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <a href="{{ route('admin.providers.pending') }}"
           class="card p-5 flex items-center gap-4 hover:border-yellow-500/40 transition">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl"
                 style="background:rgba(247,151,30,0.15)">⏳</div>
            <div>
                <p class="text-2xl font-black" style="color:#F97316">
                    {{ $stats['pending_providers'] }}
                </p>
                <p class="text-gray-400 text-sm">Pending Verifications</p>
            </div>
        </a>

        <a href="{{ route('admin.moderation.index') }}"
           class="card p-5 flex items-center gap-4 hover:border-red-500/40 transition">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl"
                 style="background:rgba(239,68,68,0.15)">🚨</div>
            <div>
                <p class="text-2xl font-black" style="color:#ef4444">
                    {{ $stats['pending_moderation'] }}
                </p>
                <p class="text-gray-400 text-sm">Awaiting Moderation</p>
            </div>
        </a>

        <div class="card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl"
                 style="background:rgba(16,185,129,0.15)">⭐</div>
            <div>
                <p class="text-2xl font-black" style="color:#10b981">
                    {{ $stats['avg_rating'] }}★
                </p>
                <p class="text-gray-400 text-sm">Platform Avg Rating</p>
            </div>
        </div>
    </div>

    {{-- 3 colonnes --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Recent Users --}}
        <div class="card p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-white">Recent Users</h2>
                <a href="{{ route('admin.users.index') }}"
                   class="text-xs" style="color:#A855F7">View all →</a>
            </div>
            <div class="space-y-3">
                @foreach($recentUsers as $user)
                <div class="flex items-center gap-3">
                    <img src="{{ $user->avatar
                                ? asset('storage/' . $user->avatar)
                                : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=1a1a2e&color=a855f7&size=40' }}"
                         class="w-8 h-8 rounded-full object-cover flex-shrink-0"
                         alt="">
                    <div class="flex-1 min-w-0">
                        <p class="text-white text-sm font-medium truncate">{{ $user->name }}</p>
                        <p class="text-gray-500 text-xs capitalize">{{ $user->role }}</p>
                    </div>
                    @if($user->is_banned)
                    <span class="text-xs px-2 py-0.5 rounded-full"
                          style="background:rgba(239,68,68,0.15); color:#ef4444">Banned</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Reservations --}}
        <div class="card p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-white">Recent Reservations</h2>
            </div>
            <div class="space-y-3">
                @foreach($recentReservations as $res)
                @php
                    $colors = [
                        'pending'   => '#F97316',
                        'accepted'  => '#10b981',
                        'confirmed' => '#A855F7',
                        'completed' => '#10b981',
                        'cancelled' => '#6b7280',
                        'rejected'  => '#ef4444',
                    ];
                @endphp
                <div class="flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-white text-sm font-medium truncate">
                            {{ $res->service->title ?? 'N/A' }}
                        </p>
                        <p class="text-gray-500 text-xs">
                            {{ $res->client->name }} → {{ $res->provider->providerProfile->business_name ?? $res->provider->name }}
                        </p>
                    </div>
                    <span class="text-xs font-semibold flex-shrink-0"
                          style="color:{{ $colors[$res->status] ?? '#6b7280' }}">
                        {{ ucfirst($res->status) }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Payments --}}
        <div class="card p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-white">Recent Payments</h2>
            </div>
            <div class="space-y-3">
                @foreach($recentPayments as $payment)
                <div class="flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-white text-sm font-medium truncate">
                            {{ $payment->reservation->client->name ?? 'N/A' }}
                        </p>
                        <p class="text-gray-500 text-xs">
                            {{ $payment->paid_at?->format('d M Y') }}
                            · {{ ucfirst($payment->method) }}
                        </p>
                    </div>
                    <span class="font-bold text-sm flex-shrink-0 gradient-text">
                        {{ number_format($payment->amount, 0) }} MAD
                    </span>
                </div>
                @endforeach
                @if($recentPayments->isEmpty())
                <p class="text-gray-500 text-sm text-center py-4">No payments yet</p>
                @endif
            </div>
        </div>

    </div>

    {{-- Flagged publications --}}
    @if($flaggedPublications->count() > 0)
    <div class="card p-5 mt-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-white">🚨 Flagged Publications</h2>
            <a href="{{ route('admin.moderation.index') }}"
               class="text-xs" style="color:#ef4444">Review all →</a>
        </div>
        <div class="space-y-3">
            @foreach($flaggedPublications as $pub)
            <div class="flex items-center gap-3 p-3 rounded-xl"
                 style="background:rgba(239,68,68,0.05); border:1px solid rgba(239,68,68,0.15)">
                @if($pub->media && count($pub->media) > 0)
                <img src="{{ asset('storage/' . $pub->media[0]) }}"
                     class="w-12 h-12 rounded-lg object-cover flex-shrink-0" alt="">
                @else
                <div class="w-12 h-12 rounded-lg flex items-center justify-center text-xl flex-shrink-0"
                     style="background:rgba(168,85,247,0.1)">📸</div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-medium">
                        {{ $pub->provider->user->name ?? 'Unknown' }}
                    </p>
                    <p class="text-gray-400 text-xs truncate">
                        {{ $pub->ai_moderation_notes ?? $pub->caption }}
                    </p>
                </div>
                <div class="flex gap-2 flex-shrink-0">
                    <form action="{{ route('admin.moderation.approve', $pub) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="text-xs px-3 py-1.5 rounded-lg font-semibold transition"
                                style="background:rgba(16,185,129,0.2); color:#10b981;
                                       border:1px solid rgba(16,185,129,0.3)">
                            ✅
                        </button>
                    </form>
                    <form action="{{ route('admin.moderation.reject', $pub) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="text-xs px-3 py-1.5 rounded-lg font-semibold transition"
                                style="background:rgba(239,68,68,0.2); color:#ef4444;
                                       border:1px solid rgba(239,68,68,0.3)">
                            ❌
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection