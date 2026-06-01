@extends('layouts.app')
@section('title', $service->title)

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('provider.services.index') }}"
           class="text-sm text-gray-400 hover:text-white transition">
            ← Back to Services
        </a>
    </div>

    <div class="card p-6 mb-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <span class="text-xs font-semibold px-2 py-1 rounded-full mb-2 inline-block"
                      style="background:rgba(168,85,247,0.15); color:#A855F7">
                    {{ $service->category->icon }} {{ $service->category->name }}
                </span>
                <h1 class="text-2xl font-black text-white">{{ $service->title }}</h1>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('provider.services.edit', $service) }}"
                   class="btn-outline text-sm px-4 py-2">Edit</a>
            </div>
        </div>

        <p class="text-gray-300 leading-relaxed mb-6">{{ $service->description }}</p>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="text-center p-3 rounded-xl"
                 style="background:rgba(168,85,247,0.1)">
                <p class="text-gray-400 text-xs">Price</p>
                <p class="font-black gradient-text">
                    {{ $service->price ? number_format($service->price,0).' MAD' : 'On request' }}
                </p>
            </div>
            <div class="text-center p-3 rounded-xl"
                 style="background:rgba(236,72,153,0.1)">
                <p class="text-gray-400 text-xs">Type</p>
                <p class="font-bold text-white capitalize">{{ $service->pricing_type }}</p>
            </div>
            @if($service->duration_hours)
            <div class="text-center p-3 rounded-xl"
                 style="background:rgba(249,115,22,0.1)">
                <p class="text-gray-400 text-xs">Duration</p>
                <p class="font-bold text-white">{{ $service->duration_hours }}h</p>
            </div>
            @endif
            @if($service->max_guests)
            <div class="text-center p-3 rounded-xl"
                 style="background:rgba(16,185,129,0.1)">
                <p class="text-gray-400 text-xs">Max Guests</p>
                <p class="font-bold text-white">{{ $service->max_guests }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Gallery --}}
    @if($service->gallery && count($service->gallery) > 0)
    <div class="card p-6 mb-6">
        <h2 class="text-lg font-bold text-white mb-4">Gallery</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            @foreach($service->gallery as $img)
            <div class="aspect-square rounded-xl overflow-hidden">
                <img src="{{ asset('storage/' . $img) }}"
                     class="w-full h-full object-cover hover:scale-105 transition duration-300"
                     alt="Service photo">
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Cancellation policy --}}
    @if($service->cancellation_policy)
    <div class="card p-6">
        <h2 class="text-lg font-bold text-white mb-2">Cancellation Policy</h2>
        <p class="text-gray-400 text-sm">{{ $service->cancellation_policy }}</p>
    </div>
    @endif

</div>
@endsection