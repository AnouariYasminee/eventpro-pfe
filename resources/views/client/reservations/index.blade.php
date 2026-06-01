@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')
@section('title', 'My Reservations')

@section('content')
<div class="max-w-5xl mx-auto">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-black text-white">My Reservations</h1>
            <p class="text-gray-400 mt-1">Track all your event bookings</p>
        </div>
        <a href="{{ route('search') }}" class="btn-primary">+ New Booking</a>
    </div>

    {{-- Status filters --}}
    <div class="flex gap-2 mb-6 flex-wrap">
        @foreach(['all' => 'All', 'pending' => '⏳ Pending', 'accepted' => '✅ Accepted',
                  'confirmed' => '🎯 Confirmed', 'completed' => '🎉 Completed',
                  'cancelled' => '❌ Cancelled'] as $val => $label)
        <a href="{{ route('client.reservations.index', ['status' => $val === 'all' ? null : $val]) }}"
           class="px-4 py-1.5 rounded-full text-sm font-medium transition border
                  {{ request('status', 'all') === $val
                      ? 'text-white border-purple-500'
                      : 'border-white/10 text-gray-400 hover:text-white' }}"
           style="{{ request('status', 'all') === $val
                    ? 'background:linear-gradient(135deg,#7C3AED,#EC4899)'
                    : '' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    @if($reservations->count() > 0)
    <div class="space-y-4">
        @foreach($reservations as $res)
        <div class="card p-5 hover:border-purple-500/40 transition">
            <div class="flex items-start gap-4">

                {{-- Service icon --}}
                <div class="w-14 h-14 rounded-xl flex items-center justify-center
                            text-2xl flex-shrink-0"
                     style="background:linear-gradient(135deg,rgba(124,58,237,0.2),rgba(236,72,153,0.1))">
                    {{ $res->service->category->icon ?? '🎯' }}
                </div>

                {{-- Info --}}
                <div class="flex-1">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-white">{{ $res->service->title }}</h3>
                            <p class="text-gray-400 text-sm">
                                by {{ $res->provider->providerProfile->business_name ?? $res->provider->name }}
                            </p>
                        </div>

                        {{-- Status badge --}}
                        @php
                            $statusConfig = [
                                'pending'   => ['bg' => 'rgba(249,115,22,0.15)',  'color' => '#F97316', 'icon' => '⏳'],
                                'accepted'  => ['bg' => 'rgba(16,185,129,0.15)',  'color' => '#10b981', 'icon' => '✅'],
                                'confirmed' => ['bg' => 'rgba(168,85,247,0.15)',  'color' => '#A855F7', 'icon' => '🎯'],
                                'completed' => ['bg' => 'rgba(16,185,129,0.15)',  'color' => '#10b981', 'icon' => '🎉'],
                                'cancelled' => ['bg' => 'rgba(107,114,128,0.15)', 'color' => '#6b7280', 'icon' => '❌'],
                                'rejected'  => ['bg' => 'rgba(239,68,68,0.15)',   'color' => '#ef4444', 'icon' => '🚫'],
                            ][$res->status] ?? ['bg' => 'rgba(107,114,128,0.15)', 'color' => '#6b7280', 'icon' => '?'];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-semibold flex-shrink-0"
                              style="background:{{ $statusConfig['bg'] }}; color:{{ $statusConfig['color'] }}">
                            {{ $statusConfig['icon'] }} {{ ucfirst($res->status) }}
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-400">
                        <span>📅 {{ $res->event_date->format('d M Y, H:i') }}</span>
                        <span>📍 {{ Str::limit($res->event_address, 40) }}</span>
                        @if($res->total_price > 0)
                        <span class="gradient-text font-bold">
                            {{ number_format($res->total_price, 0) }} MAD
                        </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-3 mt-3">
                        <span class="text-xs text-gray-500 font-mono">
                            Ref: {{ $res->ref_code }}
                        </span>
                        <a href="{{ route('client.reservations.show', $res) }}"
                           class="text-xs px-3 py-1 rounded-lg border border-white/10
                                  text-gray-400 hover:text-white hover:border-purple-500/50 transition">
                            View Details
                        </a>
                        @if($res->status === 'pending')
                        <form action="{{ route('client.reservations.destroy', $res) }}"
                              method="POST"
                              onsubmit="return confirm('Cancel this reservation?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-xs px-3 py-1 rounded-lg border border-red-500/30
                                           text-red-400 hover:bg-red-500/10 transition">
                                Cancel
                            </button>
                        </form>
                        @endif
                    </div>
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
        <p class="text-gray-400 mb-6">Start by finding the perfect provider</p>
        <a href="{{ route('search') }}" class="btn-primary">Find Providers →</a>
    </div>
    @endif

</div>
@endsection