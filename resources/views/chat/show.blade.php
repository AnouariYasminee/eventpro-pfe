@extends('layouts.app')

@section('title', 'Chat with ' . $user->name)

@section('content')
<div class="max-w-3xl mx-auto">

    {{-- Header --}}
    <div class="card p-4 mb-4 flex items-center gap-3">

        <a href="{{ route('chat.index') }}"
           class="text-gray-400 hover:text-white transition mr-1 text-lg">
            ←
        </a>

        <div class="p-0.5 rounded-full"
             style="background:linear-gradient(135deg,#7C3AED,#EC4899)">
            <img
                src="{{ $user->avatar
                    ? asset('storage/' . $user->avatar)
                    : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=1a1a2e&color=a855f7' }}"
                class="w-10 h-10 rounded-full object-cover block"
                alt="{{ $user->name }}">
        </div>

        <div class="flex-1">
            <h2 class="font-bold text-white">{{ $user->name }}</h2>
            <p class="text-xs capitalize" style="color:#A855F7">
                {{ $user->role }}
            </p>
        </div>

        @if(auth()->user()->role === 'client' && $user->role === 'provider' && $user->providerProfile)
            <a href="{{ route('provider.show', $user->providerProfile->id) }}"
               class="btn-outline text-xs px-4 py-2">
                View Profile
            </a>
        @endif

    </div>

    {{-- Chat Box --}}
    <div class="card overflow-hidden"
         x-data="chatApp()"
         x-init="scrollBottom()">

        {{-- Messages --}}
        <div x-ref="messagesContainer"
             class="p-4 overflow-y-auto"
             style="height:450px; display:flex; flex-direction:column; gap:12px;">

            @forelse($messages as $msg)

                <div class="flex {{ $msg->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">

                    <div class="flex items-end gap-2
                        {{ $msg->sender_id === auth()->id() ? 'flex-row-reverse' : '' }}"
                        style="max-width:75%">

                        {{-- Avatar --}}
                        <img
                            src="{{ $msg->sender->avatar
                                ? asset('storage/' . $msg->sender->avatar)
                                : 'https://ui-avatars.com/api/?name=' . urlencode($msg->sender->name) . '&background=1a1a2e&color=a855f7&size=40' }}"
                            class="w-7 h-7 rounded-full object-cover flex-shrink-0"
                            alt="">

                        {{-- Bubble --}}
                        <div
                            class="px-4 py-2.5 text-sm"
                            style="{{ $msg->sender_id === auth()->id()
                                ? 'background:linear-gradient(135deg,#7C3AED,#EC4899); color:white; border-radius:18px 18px 4px 18px;'
                                : 'background:rgba(255,255,255,0.08); color:#e5e7eb; border-radius:18px 18px 18px 4px;' }}">

                            <p>{{ $msg->body }}</p>

                            <p class="text-xs mt-1 opacity-60
                                {{ $msg->sender_id === auth()->id() ? 'text-right' : '' }}">

                                {{ $msg->created_at->format('H:i') }}

                                @if($msg->sender_id === auth()->id() && $msg->read_at)
                                    · ✓✓
                                @endif

                            </p>

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-16 text-gray-500">
                    <span class="text-5xl block mb-3">👋</span>
                    <p class="text-sm">Start the conversation!</p>
                </div>

            @endforelse

        </div>

        {{-- Input --}}
        <div style="padding:16px; border-top:1px solid rgba(255,255,255,0.05);">

            <form
                action="{{ route('chat.send', $conversation->id) }}"
                method="POST"
                class="flex gap-3 items-end">

                @csrf

                <textarea
                    name="body"
                    rows="1"
                    placeholder="Type a message..."
                    class="input-field"
                    style="flex:1; resize:none; min-height:44px; max-height:120px;"
                    required></textarea>

                <button
                    type="submit"
                    style="width:48px; height:48px; border-radius:50%;
                           border:none;
                           background:linear-gradient(135deg,#7C3AED,#EC4899);
                           cursor:pointer;
                           display:flex;
                           align-items:center;
                           justify-content:center;">

                    <svg width="20" height="20"
                         fill="none"
                         stroke="white"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>

                    </svg>

                </button>

            </form>

        </div>

    </div>

</div>

@push('scripts')

<script>
function chatApp() {
    return {

        scrollBottom() {
            this.$nextTick(() => {
                const container = this.$refs.messagesContainer;

                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            });
        }

    }
}
</script>

@endpush

@endsection