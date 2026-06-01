@extends('layouts.app')
@section('title', 'Provider Dashboard')

@section('content')
<div class="max-w-5xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">
            Provider Dashboard 🎯
        </h1>
        <p class="text-gray-400 mt-1">Manage your services, bookings and publications</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5">
            <p class="text-gray-400 text-xs uppercase tracking-wide">Services</p>
            <p class="text-3xl font-bold text-white mt-1">0</p>
        </div>
        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5">
            <p class="text-gray-400 text-xs uppercase tracking-wide">Reservations</p>
            <p class="text-3xl font-bold text-indigo-400 mt-1">0</p>
        </div>
        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5">
            <p class="text-gray-400 text-xs uppercase tracking-wide">Rating</p>
            <p class="text-3xl font-bold text-yellow-400 mt-1">—</p>
        </div>
        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5">
            <p class="text-gray-400 text-xs uppercase tracking-wide">Revenue</p>
            <p class="text-3xl font-bold text-green-400 mt-1">0 MAD</p>
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <a href="{{ route('provider.services.create') }}"
           class="flex items-center gap-3 bg-indigo-600 hover:bg-indigo-500
                  rounded-2xl p-4 transition">
            <span class="text-2xl">➕</span>
            <p class="font-semibold text-white text-sm">Add Service</p>
        </a>
        <a href="{{ route('provider.publications.create') }}"
           class="flex items-center gap-3 bg-gray-900 border border-gray-700
                  hover:border-indigo-500 rounded-2xl p-4 transition">
            <span class="text-2xl">📸</span>
            <p class="font-semibold text-white text-sm">New Publication</p>
        </a>
        <a href="{{ route('provider.reservations.index') }}"
           class="flex items-center gap-3 bg-gray-900 border border-gray-700
                  hover:border-indigo-500 rounded-2xl p-4 transition">
            <span class="text-2xl">📅</span>
            <p class="font-semibold text-white text-sm">View Bookings</p>
        </a>
    </div>

    {{-- Pending reservations --}}
    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6">
        <h2 class="text-lg font-semibold text-white mb-4">Pending Reservations</h2>
        <div class="text-center py-12 text-gray-500">
            <span class="text-4xl block mb-3">📭</span>
            <p>No pending reservations.</p>
        </div>
    </div>

</div>
@endsection