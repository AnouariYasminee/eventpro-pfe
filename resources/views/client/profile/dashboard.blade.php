@extends('layouts.app')
@section('title', 'Provider Dashboard')
@section('content')
<div class="max-w-5xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">
            Provider Dashboard <span class="gradient-text">🎯</span>
        </h1>
        <p class="text-gray-400 mt-1">Manage your services and bookings</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        @foreach([
            ['Services',     '0', '#A855F7'],
            ['Reservations', '0', '#EC4899'],
            ['Rating',       '—', '#F97316'],
            ['Revenue',      '0 MAD', '#10b981'],
        ] as $stat)
        <div class="card p-5">
            <p class="text-gray-400 text-xs uppercase tracking-wide">{{ $stat[0] }}</p>
            <p class="text-2xl font-black mt-1" style="color:{{ $stat[2] }}">{{ $stat[1] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <a href="{{ route('provider.services.create') }}"
           class="btn-primary justify-start p-4 rounded-2xl">
            ➕ Add Service
        </a>
        <a href="{{ route('provider.publications.create') }}"
           class="card flex items-center gap-3 p-4 hover:border-purple-500/40 transition">
            <span>📸</span><span class="font-semibold text-white text-sm">New Publication</span>
        </a>
        <a href="{{ route('provider.reservations.index') }}"
           class="card flex items-center gap-3 p-4 hover:border-purple-500/40 transition">
            <span>📅</span><span class="font-semibold text-white text-sm">View Bookings</span>
        </a>
    </div>

    <div class="card p-6">
        <h2 class="text-lg font-bold text-white mb-4">Pending Reservations</h2>
        <div class="text-center py-12 text-gray-500">
            <span class="text-4xl block mb-3">📭</span>
            <p>No pending reservations.</p>
        </div>
    </div>

</div>
@endsection