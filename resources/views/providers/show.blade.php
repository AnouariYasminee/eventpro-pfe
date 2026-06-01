@extends('layouts.app')
@section('title', $provider->business_name ?? 'Provider Profile')

@section('content')
<div class="max-w-4xl mx-auto">

    {{-- Cover + Avatar --}}
    <div class="card mb-6 overflow-hidden">
        <div class="h-40 relative"
             style="background:linear-gradient(135deg,#7C3AED,#EC4899,#F97316)"></div>

        <div class="p-6 relative">
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 -mt-16">

                {{-- Avatar --}}
                <div class="p-1 rounded-full w-fit"
                     style="background:linear-gradient(135deg,#7C3AED,#EC4899,#F97316)">
                    <img src="{{ $provider->user->avatar
                                ? asset('storage/' . $provider->user->avatar)
                                : 'https://ui-avatars.com/api/?name=' . urlencode($provider->user->name) . '&background=1a1a2e&color=a855f7&size=128' }}"
                         class="w-24 h-24 rounded-full object-cover block border-4"
                         style="border-color:#0A0A0F"
                         alt="{{ $provider->business_name }}">
                </div>

                {{-- Info --}}
                <div class="flex-1 pb-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-2xl font-black text-white">
                            {{ $provider->business_name }}
                        </h1>
                        @if($provider->isVerified())
                            <span title="Verified">✅</span>
                        @endif
                    </div>
                    <p class="text-gray-400 text-sm">{{ $provider->user->name }}</p>
                    @if($provider->city)
                        <p class="text-gray-500 text-sm mt-0.5">📍 {{ $provider->city }}</p>
                    @endif

                    {{-- Actions --}}
                    <div class="flex gap-3 mt-3 flex-wrap">
                        @auth
                        @if(auth()->user()->isClient())
                        <a href="{{ route('chat.show', $provider->user) }}"
                           class="btn-outline text-sm px-4 py-2">
                            💬 Send Message
                        </a>
                        @endif
                        @endauth
                    </div>
                </div>

                {{-- Rating --}}
                <div class="text-center pb-1">
                    <div class="text-3xl font-black gradient-text">
                        {{ number_format($provider->rating_avg, 1) }}
                    </div>
                    <div class="text-yellow-400 text-sm">★★★★★</div>
                    <div class="text-gray-500 text-xs">{{ $provider->review_count }} reviews</div>
                </div>

            </div>

            {{-- Bio --}}
            @if($provider->bio)
            <p class="text-gray-300 mt-4 text-sm leading-relaxed">
                {{ $provider->bio }}
            </p>
            @endif

            {{-- Social links --}}
            @if($provider->social_links)
            <div class="flex gap-3 mt-4 flex-wrap">
                @if(!empty($provider->social_links['instagram']))
                <a href="{{ $provider->social_links['instagram'] }}" target="_blank"
                   class="text-gray-400 hover:text-pink-400 transition text-sm">
                    📸 Instagram
                </a>
                @endif
                @if(!empty($provider->social_links['facebook']))
                <a href="{{ $provider->social_links['facebook'] }}" target="_blank"
                   class="text-gray-400 hover:text-blue-400 transition text-sm">
                    👥 Facebook
                </a>
                @endif
                @if(!empty($provider->social_links['tiktok']))
                <a href="{{ $provider->social_links['tiktok'] }}" target="_blank"
                   class="text-gray-400 hover:text-purple-400 transition text-sm">
                    🎵 TikTok
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>

    {{-- Services --}}
    <div class="mb-6">
        <h2 class="text-xl font-bold text-white mb-4">Services</h2>
        @if($provider->services->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($provider->services as $service)
            <div class="card p-5 hover:border-purple-500/40 transition">
                <h3 class="font-bold text-white">{{ $service->title }}</h3>
                <p class="text-gray-400 text-sm mt-1 line-clamp-2">
                    {{ $service->description }}
                </p>
                <div class="flex items-center justify-between mt-3">
                    <span class="font-bold gradient-text">
                        @if($service->price)
                            {{ number_format($service->price, 0) }} MAD
                        @else
                            Sur devis
                        @endif
                    </span>
                    @auth
                    @if(auth()->user()->isClient())
                    <a href="{{ route('client.reservations.create', ['service' => $service->id]) }}"
                       class="btn-primary text-xs px-4 py-1.5">
                        Book Now
                    </a>
                    @endif
                    @endauth
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="card p-8 text-center text-gray-500">
            No services published yet.
        </div>
        @endif
    </div>

   {{-- Reviews --}}
<div class="mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-bold text-white">
            Reviews ⭐
            <span class="text-gray-500 text-base font-normal ml-2">
                ({{ $provider->review_count }})
            </span>
        </h2>
        @if($provider->review_count > 0)
        <div class="flex items-center gap-2">
            <span class="text-2xl font-black gradient-text">
                {{ number_format($provider->rating_avg, 1) }}
            </span>
            <div class="text-yellow-400">★★★★★</div>
        </div>
        @endif
    </div>

    @php
        $reviews = \App\Models\Review::where('provider_id', $provider->user_id)
            ->where('is_visible', true)
            ->with(['client', 'reservation.service'])
            ->latest()
            ->take(5)
            ->get();
    @endphp

    @if($reviews->count() > 0)
    <div class="space-y-4">
        @foreach($reviews as $review)
        <div class="card p-5">
            <div class="flex items-start gap-3">
                <img src="{{ $review->client->avatar
                            ? asset('storage/' . $review->client->avatar)
                            : 'https://ui-avatars.com/api/?name=' . urlencode($review->client->name) . '&background=1a1a2e&color=a855f7&size=40' }}"
                     class="w-10 h-10 rounded-full object-cover flex-shrink-0"
                     alt="{{ $review->client->name }}">

                <div class="flex-1">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-semibold text-white text-sm">
                            {{ $review->client->name }}
                        </p>
                        <span class="text-xs text-gray-500">
                            {{ $review->created_at->diffForHumans() }}
                        </span>
                    </div>

                    {{-- Stars --}}
                    <div class="flex gap-0.5 my-1">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }}">★</span>
                        @endfor
                    </div>

                    @if($review->comment)
                    <p class="text-gray-300 text-sm leading-relaxed">
                        {{ $review->comment }}
                    </p>
                    @endif

                    {{-- Service --}}
                    @if($review->reservation?->service)
                    <p class="text-xs text-gray-500 mt-1">
                        Service: {{ $review->reservation->service->title }}
                    </p>
                    @endif

                    {{-- Provider reply --}}
                    @if($review->provider_reply)
                    <div class="mt-3 p-3 rounded-xl"
                         style="background:rgba(168,85,247,0.08);
                                border-left:3px solid rgba(168,85,247,0.5)">
                        <p class="text-xs font-semibold mb-1" style="color:#A855F7">
                            Response from {{ $provider->business_name }}:
                        </p>
                        <p class="text-gray-300 text-sm">{{ $review->provider_reply }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @else
    <div class="card p-8 text-center text-gray-500">
        <span class="text-4xl block mb-2">⭐</span>
        <p>No reviews yet. Be the first to review!</p>
    </div>
    @endif
</div>

</div>
@endsection