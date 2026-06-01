@extends('layouts.app')
@section('title', 'Find Providers')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">Find Providers 🔍</h1>
        <p class="text-gray-400 mt-1">Discover verified event professionals</p>
    </div>

    {{-- Search + Filters --}}
    <form method="GET" action="{{ route('search') }}" class="mb-8">
        <div class="card p-5 space-y-4">

            {{-- Search bar --}}
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                </svg>
                <input type="text" name="q"
                       value="{{ request('q') }}"
                       placeholder="Search photographers, DJs, caterers, wedding..."
                       class="input-field pl-12 py-4 text-base">
            </div>

            {{-- Filters --}}
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                <select name="category" class="input-field text-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                            {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->icon }} {{ $cat->name }}
                    </option>
                    @endforeach
                </select>

                <input type="text" name="city"
                       value="{{ request('city') }}"
                       placeholder="📍 City"
                       class="input-field text-sm">

                <input type="number" name="budget_min"
                       value="{{ request('budget_min') }}"
                       placeholder="💰 Min (MAD)"
                       class="input-field text-sm" min="0">

                <input type="number" name="budget_max"
                       value="{{ request('budget_max') }}"
                       placeholder="💰 Max (MAD)"
                       class="input-field text-sm" min="0">

                <select name="min_rating" class="input-field text-sm">
                    <option value="">⭐ Any Rating</option>
                    <option value="4" {{ request('min_rating') == 4 ? 'selected' : '' }}>4+ Stars</option>
                    <option value="3" {{ request('min_rating') == 3 ? 'selected' : '' }}>3+ Stars</option>
                    <option value="2" {{ request('min_rating') == 2 ? 'selected' : '' }}>2+ Stars</option>
                </select>
            </div>

            <div class="flex items-center justify-between">
                <select name="sort" class="input-field text-sm w-48">
                    <option value="rating_avg"   {{ request('sort') === 'rating_avg'   ? 'selected' : '' }}>⭐ Best Rating</option>
                    <option value="review_count" {{ request('sort') === 'review_count' ? 'selected' : '' }}>💬 Most Reviews</option>
                    <option value="created_at"   {{ request('sort') === 'created_at'   ? 'selected' : '' }}>🆕 Newest</option>
                    <option value="min_price"    {{ request('sort') === 'min_price'    ? 'selected' : '' }}>💰 Price</option>
                </select>

                <div class="flex gap-2">
                    @if(request()->hasAny(['q','category','city','budget_min','budget_max','min_rating']))
                    <a href="{{ route('search') }}"
                       class="px-4 py-2 rounded-xl text-sm text-gray-400
                              hover:text-white border border-white/10 transition">
                        ✕ Clear
                    </a>
                    @endif
                    <button type="submit" class="btn-primary px-6 py-2">
                        Search
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- Suggested Packs (IA) --}}
    @auth
    @if(auth()->user()->role === 'client' && !empty($suggestedPacks))
    <div class="mb-8">
        <h2 class="text-lg font-bold text-white mb-3">
            🤖 <span class="gradient-text">AI Suggested Packs</span>
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach($suggestedPacks as $pack)
            <div class="card p-4 hover:border-purple-500/40 transition cursor-pointer">
                <p class="font-bold text-white text-sm">{{ $pack['name'] }}</p>
                <p class="text-gray-400 text-xs mt-1">{{ $pack['description'] }}</p>
                <div class="flex flex-wrap gap-1 mt-2">
                    @foreach($pack['categories'] as $cat)
                    <span class="text-xs px-1.5 py-0.5 rounded-full"
                          style="background:rgba(168,85,247,0.15); color:#A855F7">
                        {{ $cat }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Recommended (IA) --}}
    @if(!empty($recommended) && !request()->hasAny(['q','category','city']))
    <div class="mb-8">
        <h2 class="text-lg font-bold text-white mb-3">
            ✨ <span class="gradient-text">Recommended for You</span>
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach($recommended as $rec)
            @php $rec = (object)$rec; @endphp
            <a href="{{ route('provider.show', $rec->id) }}"
               class="card p-4 hover:border-purple-500/40 transition hover:-translate-y-1">
                <div class="flex items-center gap-2 mb-2">
                    <img src="{{ isset($rec->user['avatar']) && $rec->user['avatar']
                                ? asset('storage/' . $rec->user['avatar'])
                                : 'https://ui-avatars.com/api/?name=' . urlencode($rec->business_name) . '&background=1a1a2e&color=a855f7' }}"
                         class="w-8 h-8 rounded-full object-cover">
                    <div class="min-w-0">
                        <p class="text-white text-xs font-semibold truncate">
                            {{ $rec->business_name }}
                        </p>
                        <p class="text-yellow-400 text-xs">
                            {{ number_format($rec->rating_avg, 1) }}★
                        </p>
                    </div>
                </div>
                @if($rec->city)
                <p class="text-gray-500 text-xs">📍 {{ $rec->city }}</p>
                @endif
            </a>
            @endforeach
        </div>
    </div>
    @endif
    @endauth

    {{-- Results count --}}
    <div class="flex items-center justify-between mb-4">
        <p class="text-gray-400 text-sm">
            <span class="text-white font-bold">{{ $providers->total() }}</span>
            provider{{ $providers->total() > 1 ? 's' : '' }} found
        </p>
    </div>

    {{-- Results grid --}}
    @if($providers->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
        @foreach($providers as $provider)
        <a href="{{ route('provider.show', $provider->id) }}"
           class="card group hover:border-purple-500/40 transition-all duration-300
                  hover:-translate-y-1 overflow-hidden block">

            {{-- Cover --}}
            <div class="h-24 relative"
                 style="background:linear-gradient(135deg,
                    hsl({{ ($provider->id * 47) % 360 }},50%,15%),
                    hsl({{ ($provider->id * 47 + 120) % 360 }},50%,10%))">
                <div class="absolute inset-0 opacity-40"
                     style="background:linear-gradient(135deg,#7C3AED44,#EC489944)"></div>
            </div>

            <div class="p-5 -mt-8 relative">
                {{-- Avatar --}}
                <div class="p-0.5 rounded-full w-fit mb-3"
                     style="background:linear-gradient(135deg,#7C3AED,#EC4899,#F97316)">
                    <img src="{{ $provider->user->avatar
                                ? asset('storage/' . $provider->user->avatar)
                                : 'https://ui-avatars.com/api/?name=' . urlencode($provider->business_name) . '&background=1a1a2e&color=a855f7&size=80' }}"
                         class="w-14 h-14 rounded-full object-cover block border-2"
                         style="border-color:#111118"
                         alt="{{ $provider->business_name }}">
                </div>

                {{-- Info --}}
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <h3 class="font-bold text-white group-hover:text-purple-300
                                   transition truncate">
                            {{ $provider->business_name }}
                            @if($provider->isVerified())
                                <span class="text-sm">✅</span>
                            @endif
                        </h3>
                        @if($provider->city)
                        <p class="text-gray-500 text-xs mt-0.5">📍 {{ $provider->city }}</p>
                        @endif
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="font-black gradient-text text-lg">
                            {{ number_format($provider->rating_avg, 1) }}
                        </p>
                        <p class="text-yellow-400 text-xs">★</p>
                        <p class="text-gray-600 text-xs">{{ $provider->review_count }}</p>
                    </div>
                </div>

                @if($provider->bio)
                <p class="text-gray-400 text-xs mt-2 line-clamp-2">{{ $provider->bio }}</p>
                @endif

                {{-- Service categories --}}
                @if($provider->services->count() > 0)
                <div class="flex flex-wrap gap-1 mt-3">
                    @foreach($provider->services->take(3) as $service)
                    <span class="text-xs px-2 py-0.5 rounded-full"
                          style="background:rgba(168,85,247,0.1); color:#A855F7">
                        {{ $service->category->icon ?? '' }} {{ $service->category->name ?? '' }}
                    </span>
                    @endforeach
                </div>
                @endif

                {{-- Price --}}
                @php $minPrice = $provider->services->min('price'); @endphp
                @if($minPrice)
                <div class="flex items-center justify-between mt-3 pt-3 border-t border-white/5">
                    <span class="text-xs text-gray-500">From</span>
                    <span class="text-sm font-bold gradient-text">
                        {{ number_format($minPrice, 0) }} MAD
                    </span>
                </div>
                @endif
            </div>
        </a>
        @endforeach
    </div>

    <div class="mt-4">{{ $providers->links() }}</div>

    @else
    <div class="card p-20 text-center">
        <span class="text-6xl block mb-4">🔍</span>
        <h3 class="text-xl font-bold text-white mb-2">No providers found</h3>
        <p class="text-gray-400 mb-6">Try different search criteria</p>
        <a href="{{ route('search') }}" class="btn-outline">Clear Filters</a>
    </div>
    @endif

</div>
@endsection