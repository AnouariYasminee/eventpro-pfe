@extends('layouts.app')
@section('title', 'Find Event Professionals')

@section('content')

{{-- Hero --}}
<div class="text-center py-20 relative">
    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-medium
                border border-purple-500/30 text-purple-400 mb-6"
         style="background: rgba(124,58,237,0.1)">
        🎉 Morocco's #1 Event Platform
    </div>

    <h1 class="text-5xl sm:text-7xl font-black text-white leading-tight mb-6">
        Your perfect event<br>
        <span class="gradient-text">starts here</span>
    </h1>

    <p class="text-gray-400 text-lg max-w-xl mx-auto mb-10">
        Find photographers, DJs, caterers, decorators and more.
        All verified. All in one place.
    </p>

    {{-- Search --}}
    <form action="{{ route('search') }}" method="GET"
          class="flex flex-col sm:flex-row gap-3 max-w-2xl mx-auto">
        <div class="flex-1 relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
            </svg>
            <input type="text" name="q"
                   placeholder="Wedding photographer in Casablanca..."
                   class="input-field pl-12 py-4 text-base">
        </div>
        <button type="submit" class="btn-primary px-8 py-4 text-base">
            Search Now
        </button>
    </form>

    {{-- Stats --}}
    <div class="flex items-center justify-center gap-8 mt-12">
        @foreach([['500+', 'Providers'], ['2K+', 'Events Done'], ['4.9★', 'Avg Rating']] as $stat)
        <div class="text-center">
            <p class="text-2xl font-black gradient-text">{{ $stat[0] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">{{ $stat[1] }}</p>
        </div>
        @endforeach
    </div>
</div>

{{-- Categories --}}
<div class="mb-20">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-black text-white">Browse by Event Type</h2>
        <a href="{{ route('search') }}" class="text-sm text-purple-400 hover:text-purple-300 transition">
            View all →
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        @foreach($categories as $cat)
        <a href="{{ route('search', ['category' => $cat->id]) }}"
           class="group card p-6 text-center hover:border-purple-500/40 transition-all duration-300
                  hover:-translate-y-1 cursor-pointer">
            <div class="text-4xl mb-3 group-hover:scale-110 transition-transform duration-300">
                {{ $cat->icon }}
            </div>
            <p class="text-sm font-semibold text-gray-300 group-hover:text-white transition">
                {{ $cat->name }}
            </p>
        </a>
        @endforeach
    </div>
</div>

{{-- How it works --}}
<div class="mb-20">
    <h2 class="text-2xl font-black text-white text-center mb-12">How It Works</h2>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        @foreach([
            ['🔍', 'Search', 'Find the perfect professional for your event type and budget'],
            ['💬', 'Connect', 'Chat directly with providers and discuss your needs'],
            ['🎉', 'Celebrate', 'Book, pay securely, and enjoy your perfect event'],
        ] as $i => $step)
        <div class="card p-6 text-center relative">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl
                        mx-auto mb-4"
                 style="background: linear-gradient(135deg, rgba(124,58,237,0.3), rgba(236,72,153,0.2))">
                {{ $step[0] }}
            </div>
            <div class="absolute -top-3 -right-3 w-7 h-7 rounded-full flex items-center
                        justify-center text-xs font-black text-white"
                 style="background: linear-gradient(135deg, #7C3AED, #EC4899)">
                {{ $i + 1 }}
            </div>
            <h3 class="font-bold text-white mb-2">{{ $step[1] }}</h3>
            <p class="text-sm text-gray-400">{{ $step[2] }}</p>
        </div>
        @endforeach
    </div>
</div>

{{-- CTA Provider --}}
@guest
<div class="mb-20 rounded-3xl p-10 text-center relative overflow-hidden"
     style="background: linear-gradient(135deg, rgba(124,58,237,0.2), rgba(236,72,153,0.15), rgba(249,115,22,0.1));
            border: 1px solid rgba(168,85,247,0.2)">
    <div class="absolute inset-0 opacity-5"
         style="background: url('data:image/svg+xml,...') repeat"></div>
    <div class="relative">
        <h2 class="text-3xl font-black text-white mb-3">Are you a professional?</h2>
        <p class="text-gray-400 mb-8 max-w-md mx-auto">
            Join EventPro and connect with thousands of clients looking
            for your expertise.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('register') }}" class="btn-primary">
                Join as Provider →
            </a>
            <a href="{{ route('search') }}" class="btn-outline">
                Explore Platform
            </a>
        </div>
    </div>
</div>
@endguest

@endsection