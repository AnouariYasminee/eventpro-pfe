@extends('layouts.app')
@section('title', 'Explore Feed')

@section('content')
<div class="max-w-6xl mx-auto">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">
            ✨ Explore <span class="gradient-text">Feed</span>
        </h1>
        <p class="text-gray-400 mt-1">Discover verified event professionals</p>
    </div>

    {{-- Category filters --}}
    <div class="flex gap-2 mb-8 overflow-x-auto pb-2 scrollbar-hide">
        <a href="{{ route('feed') }}"
           class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-medium transition
                  {{ !request('category')
                      ? 'text-white'
                      : 'border border-white/10 text-gray-400 hover:text-white' }}"
           style="{{ !request('category') ? 'background:linear-gradient(135deg,#7C3AED,#EC4899)' : '' }}">
            All
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('feed', ['category' => $cat->id]) }}"
           class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-medium transition
                  {{ request('category') == $cat->id
                      ? 'text-white'
                      : 'border border-white/10 text-gray-400 hover:text-white' }}"
           style="{{ request('category') == $cat->id ? 'background:linear-gradient(135deg,#7C3AED,#EC4899)' : '' }}">
            {{ $cat->icon }} {{ $cat->name }}
        </a>
        @endforeach
    </div>

    @if($publications->count() > 0)

    {{-- Instagram-style grid --}}
    <div class="columns-2 sm:columns-3 gap-4 space-y-4">
        @foreach($publications as $pub)
        <div class="break-inside-avoid card overflow-hidden group mb-4">

            {{-- Media --}}
            @if($pub->media && count($pub->media) > 0)
            <div class="relative overflow-hidden">
                @if(str_contains($pub->media[0], '.mp4') || str_contains($pub->media[0], '.mov'))
                    <video src="{{ asset('storage/' . $pub->media[0]) }}"
                           class="w-full object-cover" autoplay muted loop></video>
                @else
                    <img src="{{ asset('storage/' . $pub->media[0]) }}"
                         class="w-full object-cover group-hover:scale-105
                                transition duration-500"
                         alt="">
                @endif

                {{-- Carousel indicator --}}
                @if(count($pub->media) > 1)
                <div class="absolute top-2 right-2 bg-black/60 text-white
                            text-xs px-2 py-0.5 rounded-full">
                    📱 {{ count($pub->media) }}
                </div>
                @endif

                {{-- Hover overlay --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/0
                            to-transparent opacity-0 group-hover:opacity-100 transition
                            flex flex-col justify-end p-4">
                    <div class="flex items-center gap-3 text-white text-sm">
                        <span>❤️ {{ $pub->likes_count }}</span>
                        <span>💬 {{ $pub->comments_count }}</span>
                    </div>
                </div>
            </div>
            @endif

            {{-- Info --}}
            <div class="p-4">
                {{-- Provider info --}}
                <div class="flex items-center gap-2 mb-3">
                    <a href="{{ route('provider.show', $pub->provider->id) }}">
                        <img src="{{ $pub->provider->user->avatar
                                    ? asset('storage/' . $pub->provider->user->avatar)
                                    : 'https://ui-avatars.com/api/?name=' . urlencode($pub->provider->user->name) . '&background=1a1a2e&color=a855f7' }}"
                             class="w-8 h-8 rounded-full object-cover border"
                             style="border-color:rgba(168,85,247,0.5)"
                             alt="">
                    </a>
                    <div>
                        <a href="{{ route('provider.show', $pub->provider->id) }}"
                           class="text-sm font-semibold text-white hover:text-purple-400 transition">
                            {{ $pub->provider->business_name }}
                        </a>
                        @if($pub->category)
                        <p class="text-xs text-gray-500">
                            {{ $pub->category->icon }} {{ $pub->category->name }}
                        </p>
                        @endif
                    </div>
                </div>

                {{-- Caption --}}
                @if($pub->caption)
                <p class="text-gray-300 text-sm line-clamp-3 mb-3">
                    {{ $pub->caption }}
                </p>
                @endif

                {{-- Actions --}}
                <div class="flex items-center justify-between">
                    <div class="flex gap-3">
                        @auth
                        <button class="text-gray-400 hover:text-pink-400 transition text-sm
                                       flex items-center gap-1">
                            ❤️ <span>{{ $pub->likes_count }}</span>
                        </button>
                        @endauth
                    </div>

                    {{-- Book Now --}}
                    @if($pub->service)
                    @auth
                    @if(auth()->user()->isClient())
                    <a href="{{ route('client.reservations.create', ['service' => $pub->service_id]) }}"
                       class="text-xs px-3 py-1.5 rounded-full font-semibold transition"
                       style="background:linear-gradient(135deg,#7C3AED,#EC4899); color:white">
                        Book Now
                    </a>
                    @endif
                    @endauth
                    @endif
                </div>

                <p class="text-xs text-gray-600 mt-2">
                    {{ $pub->created_at->diffForHumans() }}
                </p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-8">{{ $publications->links() }}</div>

    @else
    <div class="card p-20 text-center">
        <span class="text-6xl block mb-4">✨</span>
        <h3 class="text-xl font-bold text-white mb-2">No publications yet</h3>
        <p class="text-gray-400">Be the first to share your work!</p>
    </div>
    @endif

</div>
@endsection