@extends('layouts.app')
@section('title', 'My Reviews')

@section('content')
@php
    /** @var \App\Models\User $user */
    $user    = auth()->user();
    $reviews = \App\Models\Review::where('provider_id', $user->id)
        ->with(['client', 'reservation.service'])
        ->latest()
        ->paginate(10);
@endphp

<div class="max-w-4xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">My Reviews ⭐</h1>
        <p class="text-gray-400 mt-1">Manage client feedback</p>
    </div>

    {{-- Rating summary --}}
    @php $profile = $user->providerProfile; @endphp
    @if($profile && $profile->review_count > 0)
    <div class="card p-5 mb-6 flex items-center gap-6">
        <div class="text-center">
            <p class="text-5xl font-black gradient-text">
                {{ number_format($profile->rating_avg, 1) }}
            </p>
            <div class="text-yellow-400 text-lg mt-1">★★★★★</div>
            <p class="text-gray-500 text-xs mt-1">{{ $profile->review_count }} reviews</p>
        </div>
        <div class="flex-1">
            @for($i = 5; $i >= 1; $i--)
            @php
                $count = \App\Models\Review::where('provider_id', $user->id)
                    ->where('rating', $i)->count();
                $pct = $profile->review_count > 0
                    ? ($count / $profile->review_count) * 100 : 0;
            @endphp
            <div class="flex items-center gap-2 mb-1.5">
                <span class="text-xs text-yellow-400 w-4">{{ $i }}★</span>
                <div class="flex-1 h-2 rounded-full" style="background:rgba(255,255,255,0.1)">
                    <div class="h-2 rounded-full"
                         style="width:{{ $pct }}%;
                                background:linear-gradient(135deg,#7C3AED,#EC4899)">
                    </div>
                </div>
                <span class="text-xs text-gray-500 w-6">{{ $count }}</span>
            </div>
            @endfor
        </div>
    </div>
    @endif

    @if($reviews->count() > 0)
    <div class="space-y-4">
        @foreach($reviews as $review)
        <div class="card p-5">
            <div class="flex items-start gap-3">
                <img src="{{ $review->client->avatar
                            ? asset('storage/' . $review->client->avatar)
                            : 'https://ui-avatars.com/api/?name=' . urlencode($review->client->name) . '&background=1a1a2e&color=a855f7&size=40' }}"
                     class="w-10 h-10 rounded-full flex-shrink-0"
                     alt="{{ $review->client->name }}">

                <div class="flex-1">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-semibold text-white text-sm">
                                {{ $review->client->name }}
                            </p>
                            <div class="flex gap-0.5 mt-0.5">
                                @for($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }} text-sm">★</span>
                                @endfor
                            </div>
                        </div>
                        <span class="text-xs text-gray-500 flex-shrink-0">
                            {{ $review->created_at->diffForHumans() }}
                        </span>
                    </div>

                    @if($review->comment)
                    <p class="text-gray-300 text-sm mt-2">{{ $review->comment }}</p>
                    @endif

                    @if($review->reservation?->service)
                    <p class="text-xs text-gray-500 mt-1">
                        📋 {{ $review->reservation->service->title }}
                    </p>
                    @endif

                    {{-- Existing reply --}}
                    @if($review->provider_reply)
                    <div class="mt-3 p-3 rounded-xl"
                         style="background:rgba(168,85,247,0.08);
                                border-left:3px solid rgba(168,85,247,0.5)">
                        <p class="text-xs font-semibold mb-1" style="color:#A855F7">
                            Your reply:
                        </p>
                        <p class="text-gray-300 text-sm">{{ $review->provider_reply }}</p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $review->replied_at?->diffForHumans() }}
                        </p>
                    </div>

                    @else
                    {{-- Reply form --}}
                    <div class="mt-3" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="text-xs px-3 py-1.5 rounded-lg border border-white/10
                                       text-gray-400 hover:text-white hover:border-purple-500/50 transition">
                            💬 Reply to this review
                        </button>

                        <form x-show="open"
                              action="{{ route('provider.reviews.reply', $review) }}"
                              method="POST"
                              class="mt-3 space-y-2"
                              x-transition>
                            @csrf @method('POST')
                            <textarea name="reply" rows="3"
                                      class="input-field resize-none text-sm"
                                      placeholder="Write a professional reply..."
                                      required></textarea>
                            <div class="flex gap-2">
                                <button type="submit" class="btn-primary text-xs px-4 py-2">
                                    Send Reply
                                </button>
                                <button type="button" @click="open = false"
                                        class="text-xs px-4 py-2 rounded-full border border-white/10
                                               text-gray-400 hover:text-white transition">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $reviews->links() }}</div>

    @else
    <div class="card p-20 text-center">
        <span class="text-6xl block mb-4">⭐</span>
        <h3 class="text-xl font-bold text-white mb-2">No reviews yet</h3>
        <p class="text-gray-400">Complete reservations to receive reviews</p>
    </div>
    @endif

</div>
@endsection