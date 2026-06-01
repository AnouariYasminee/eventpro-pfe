@extends('layouts.app')
@section('title', 'My Services')

@section('content')
<div class="max-w-5xl mx-auto">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-black text-white">My Services</h1>
            <p class="text-gray-400 mt-1">Manage your service offerings</p>
        </div>
        <a href="{{ route('provider.services.create') }}" class="btn-primary">
            + New Service
        </a>
    </div>

    @if($services->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach($services as $service)
        <div class="card p-5 hover:border-purple-500/40 transition">

            {{-- Category badge --}}
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold px-2 py-1 rounded-full"
                      style="background:rgba(168,85,247,0.15); color:#A855F7">
                    {{ $service->category->icon ?? '' }} {{ $service->category->name }}
                </span>
                <span class="text-xs px-2 py-1 rounded-full font-semibold"
                      style="{{ $service->is_active
                                ? 'background:rgba(16,185,129,0.15); color:#10b981'
                                : 'background:rgba(239,68,68,0.15); color:#ef4444' }}">
                    {{ $service->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

            <h3 class="font-bold text-white text-lg mb-2">{{ $service->title }}</h3>
            <p class="text-gray-400 text-sm line-clamp-2 mb-4">
                {{ $service->description }}
            </p>

            {{-- Price + type --}}
            <div class="flex items-center justify-between mb-4">
                <div>
                    @if($service->price)
                        <span class="text-xl font-black gradient-text">
                            {{ number_format($service->price, 0) }} MAD
                        </span>
                        <span class="text-gray-500 text-xs ml-1">
                            / {{ $service->pricing_type }}
                        </span>
                    @else
                        <span class="text-gray-400 text-sm">Sur devis</span>
                    @endif
                </div>
                @if($service->duration_hours)
                    <span class="text-gray-500 text-xs">⏱ {{ $service->duration_hours }}h</span>
                @endif
            </div>

            {{-- Tags --}}
            @if($service->tags && count($service->tags) > 0)
            <div class="flex flex-wrap gap-1 mb-4">
                @foreach(array_slice($service->tags, 0, 3) as $tag)
                <span class="text-xs px-2 py-0.5 rounded-full"
                      style="background:rgba(255,255,255,0.05); color:#9ca3af">
                    #{{ $tag }}
                </span>
                @endforeach
            </div>
            @endif

            {{-- Actions --}}
            <div class="flex gap-2 pt-3 border-t border-white/5">
                <a href="{{ route('provider.services.show', $service) }}"
                   class="flex-1 text-center text-xs py-2 rounded-lg border border-white/10
                          text-gray-400 hover:text-white hover:border-purple-500/50 transition">
                    View
                </a>
                <a href="{{ route('provider.services.edit', $service) }}"
                   class="flex-1 text-center text-xs py-2 rounded-lg border border-white/10
                          text-gray-400 hover:text-white hover:border-purple-500/50 transition">
                    Edit
                </a>
                <form action="{{ route('provider.services.destroy', $service) }}"
                      method="POST"
                      onsubmit="return confirm('Delete this service?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="text-xs px-3 py-2 rounded-lg border border-red-500/30
                                   text-red-400 hover:bg-red-500/10 transition">
                        🗑️
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $services->links() }}</div>

    @else
    <div class="card p-16 text-center">
        <span class="text-6xl block mb-4">🎯</span>
        <h3 class="text-xl font-bold text-white mb-2">No services yet</h3>
        <p class="text-gray-400 mb-6">Create your first service to start receiving bookings</p>
        <a href="{{ route('provider.services.create') }}" class="btn-primary">
            + Create First Service
        </a>
    </div>
    @endif

</div>
@endsection