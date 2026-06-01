@extends('layouts.app')
@section('title', 'Messages')

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">Messages 💬</h1>
        <p class="text-gray-400 mt-1">Your conversations</p>
    </div>

    @if($conversations->count() > 0)
    <div class="space-y-2">
        @foreach($conversations as $conv)
        @php
            /** @var \App\Models\User $authUser */
            $authUser   = auth()->user();
            $otherUser  = $authUser->id === $conv->client_id
                          ? $conv->provider
                          : $conv->client;
            $unread     = $conv->unreadCount($authUser->id);
        @endphp

        <a href="{{ route('chat.show', $otherUser) }}"
           class="card flex items-center gap-4 p-4
                  hover:border-purple-500/40 transition block">

            {{-- Avatar --}}
            <div class="relative flex-shrink-0">
                <div class="p-0.5 rounded-full"
                     style="background:linear-gradient(135deg,#7C3AED,#EC4899)">
                    <img src="{{ $otherUser->avatar
                                ? asset('storage/' . $otherUser->avatar)
                                : 'https://ui-avatars.com/api/?name=' . urlencode($otherUser->name) . '&background=1a1a2e&color=a855f7' }}"
                         class="w-12 h-12 rounded-full object-cover block"
                         alt="{{ $otherUser->name }}">
                </div>
                @if($unread > 0)
                <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full text-xs
                             font-bold text-white flex items-center justify-center"
                      style="background:linear-gradient(135deg,#EC4899,#F97316)">
                    {{ $unread }}
                </span>
                @endif
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-semibold text-white truncate">
                        {{ $otherUser->name }}
                    </h3>
                    @if($conv->last_message_at)
                    <span class="text-xs text-gray-500 flex-shrink-0">
                        {{ $conv->last_message_at->diffForHumans() }}
                    </span>
                    @endif
                </div>
                @if($conv->lastMessage)
                <p class="text-sm text-gray-400 truncate mt-0.5">
                    @if($conv->lastMessage->sender_id === $authUser->id)
                        <span class="text-gray-600">You: </span>
                    @endif
                    {{ $conv->lastMessage->body }}
                </p>
                @endif
            </div>

            {{-- Unread indicator --}}
            @if($unread > 0)
            <div class="w-2 h-2 rounded-full flex-shrink-0"
                 style="background:linear-gradient(135deg,#A855F7,#EC4899)"></div>
            @endif

        </a>
        @endforeach
    </div>

    @else
    <div class="card p-20 text-center">
        <span class="text-6xl block mb-4">💬</span>
        <h3 class="text-xl font-bold text-white mb-2">No conversations yet</h3>
        <p class="text-gray-400 mb-6">
            Find a provider and start a conversation
        </p>
        <a href="{{ route('search') }}" class="btn-primary">
            Find Providers →
        </a>
    </div>
    @endif

</div>
@endsection