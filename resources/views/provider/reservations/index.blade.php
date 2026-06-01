@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')
@section('title', 'Reservations')

@section('content')
<div class="max-w-5xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">Reservations 📅</h1>
        <p class="text-gray-400 mt-1">Manage your incoming bookings</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        @foreach([
            ['label' => 'Pending',   'value' => $stats['pending'],   'color' => '#F97316'],
            ['label' => 'Confirmed', 'value' => $stats['confirmed'], 'color' => '#A855F7'],
            ['label' => 'Completed', 'value' => $stats['completed'], 'color' => '#10b981'],
            ['label' => 'Cancelled', 'value' => $stats['cancelled'], 'color' => '#6b7280'],
        ] as $stat)
        <div class="card p-4 text-center">
            <p class="text-2xl font-black" style="color:{{ $stat['color'] }}">
                {{ $stat['value'] }}
            </p>
            <p class="text-xs text-gray-400 mt-1">{{ $stat['label'] }}</p>
        </div>
        @endforeach
    </div>

    @if($reservations->count() > 0)
    <div class="space-y-4">
        @foreach($reservations as $res)
        <div class="card p-5">
            <div class="flex items-start gap-4">

                {{-- Client avatar --}}
                <img src="{{ $res->client->avatar
                            ? asset('storage/' . $res->client->avatar)
                            : 'https://ui-avatars.com/api/?name=' . urlencode($res->client->name) . '&background=1a1a2e&color=a855f7' }}"
                     class="w-12 h-12 rounded-full object-cover flex-shrink-0"
                     alt="{{ $res->client->name }}">

                <div class="flex-1">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-white">{{ $res->client->name }}</h3>
                            <p class="text-gray-400 text-sm">{{ $res->service->title }}</p>
                        </div>

                        {{-- Status --}}
                        @php
                            $sc = [
                                'pending'   => ['bg' => 'rgba(249,115,22,0.15)',  'color' => '#F97316', 'icon' => '⏳'],
                                'accepted'  => ['bg' => 'rgba(16,185,129,0.15)',  'color' => '#10b981', 'icon' => '✅'],
                                'confirmed' => ['bg' => 'rgba(168,85,247,0.15)',  'color' => '#A855F7', 'icon' => '🎯'],
                                'completed' => ['bg' => 'rgba(16,185,129,0.15)',  'color' => '#10b981', 'icon' => '🎉'],
                                'cancelled' => ['bg' => 'rgba(107,114,128,0.15)', 'color' => '#6b7280', 'icon' => '❌'],
                                'rejected'  => ['bg' => 'rgba(239,68,68,0.15)',   'color' => '#ef4444', 'icon' => '🚫'],
                            ][$res->status] ?? ['bg' => 'rgba(107,114,128,0.15)', 'color' => '#6b7280', 'icon' => '?'];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-semibold flex-shrink-0"
                              style="background:{{ $sc['bg'] }}; color:{{ $sc['color'] }}">
                            {{ $sc['icon'] }} {{ ucfirst($res->status) }}
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-400">
                        <span>📅 {{ $res->event_date->format('d M Y, H:i') }}</span>
                        <span>📍 {{ Str::limit($res->event_address, 35) }}</span>
                        @if($res->guest_count)
                            <span>👥 {{ $res->guest_count }} guests</span>
                        @endif
                        <span class="gradient-text font-bold">
                            {{ number_format($res->total_price, 0) }} MAD
                        </span>
                    </div>

                    @if($res->notes)
                    <p class="text-xs text-gray-500 mt-2 italic">
                        "{{ Str::limit($res->notes, 80) }}"
                    </p>
                    @endif

                    {{-- Actions --}}
                    @if($res->status === 'pending')
                    <div class="flex gap-2 mt-3">
                        <form action="{{ route('provider.reservations.status', $res) }}"
                              method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="accepted">
                            <button type="submit"
                                    class="px-4 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background:rgba(16,185,129,0.2); color:#10b981;
                                           border:1px solid rgba(16,185,129,0.3)">
                                ✅ Accept
                            </button>
                        </form>

                        <form action="{{ route('provider.reservations.status', $res) }}"
                              method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <input type="hidden" name="reason" value="Not available on this date.">
                            <button type="submit"
                                    class="px-4 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background:rgba(239,68,68,0.2); color:#ef4444;
                                           border:1px solid rgba(239,68,68,0.3)">
                                ❌ Reject
                            </button>
                        </form>
                    </div>
                    @elseif($res->status === 'accepted')
                    <div class="flex gap-2 mt-3">
                        <form action="{{ route('provider.reservations.status', $res) }}"
                              method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="completed">
                            <button type="submit"
                                    class="px-4 py-1.5 rounded-lg text-xs font-semibold transition"
                                    style="background:rgba(168,85,247,0.2); color:#A855F7;
                                           border:1px solid rgba(168,85,247,0.3)">
                                🎉 Mark as Completed
                            </button>
                        </form>
                    </div>
                    @endif

                    <p class="text-xs text-gray-600 mt-2 font-mono">{{ $res->ref_code }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $reservations->links() }}</div>

    @else
    <div class="card p-20 text-center">
        <span class="text-6xl block mb-4">📭</span>
        <h3 class="text-xl font-bold text-white mb-2">No reservations yet</h3>
        <p class="text-gray-400">Complete your profile and publish services to start receiving bookings</p>
    </div>
    @endif

</div>
@endsection