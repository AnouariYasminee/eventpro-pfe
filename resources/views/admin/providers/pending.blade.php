@extends('layouts.app')
@section('title', 'Provider Verifications')

@section('content')
<div class="max-w-5xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">Provider Verifications ✅</h1>
        <p class="text-gray-400 mt-1">Review and verify pending provider accounts</p>
    </div>

    @if($providers->count() > 0)
    <div class="space-y-4">
        @foreach($providers as $provider)
        <div class="card p-5">
            <div class="flex items-center gap-4">

                {{-- Avatar --}}
                <div class="p-0.5 rounded-full flex-shrink-0"
                     style="background:linear-gradient(135deg,#7C3AED,#EC4899)">
                    <img src="{{ $provider->user->avatar
                                ? asset('storage/' . $provider->user->avatar)
                                : 'https://ui-avatars.com/api/?name=' . urlencode($provider->user->name) . '&background=1a1a2e&color=a855f7' }}"
                         class="w-14 h-14 rounded-full object-cover block"
                         alt="">
                </div>

                {{-- Info --}}
                <div class="flex-1">
                    <h3 class="font-bold text-white text-lg">
                        {{ $provider->business_name }}
                    </h3>
                    <p class="text-gray-400 text-sm">{{ $provider->user->name }}</p>
                    <p class="text-gray-500 text-sm">
                        ✉️ {{ $provider->user->email }}
                        @if($provider->user->phone)
                            · 📞 {{ $provider->user->phone }}
                        @endif
                        @if($provider->city)
                            · 📍 {{ $provider->city }}
                        @endif
                    </p>
                    <p class="text-gray-500 text-xs mt-1">
                        Registered {{ $provider->created_at->diffForHumans() }}
                    </p>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col gap-2 flex-shrink-0">
                    <form action="{{ route('admin.providers.verify', $provider) }}"
                          method="POST">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="w-full px-5 py-2 rounded-xl text-sm font-semibold transition"
                                style="background:rgba(16,185,129,0.2); color:#10b981;
                                       border:1px solid rgba(16,185,129,0.3)">
                            ✅ Verify
                        </button>
                    </form>

                    <form action="{{ route('admin.providers.reject', $provider) }}"
                          method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="reason" value="Account does not meet our requirements.">
                        <button type="submit"
                                class="w-full px-5 py-2 rounded-xl text-sm font-semibold transition"
                                style="background:rgba(239,68,68,0.2); color:#ef4444;
                                       border:1px solid rgba(239,68,68,0.3)">
                            ❌ Reject
                        </button>
                    </form>
                </div>

            </div>

            {{-- Bio --}}
            @if($provider->bio)
            <div class="mt-4 pt-4 border-t border-white/5">
                <p class="text-gray-400 text-sm">{{ $provider->bio }}</p>
            </div>
            @endif

            {{-- Documents --}}
            @if($provider->verificationDocs->count() > 0)
            <div class="mt-3 flex gap-2 flex-wrap">
                @foreach($provider->verificationDocs as $doc)
                <a href="{{ asset('storage/' . $doc->file_path) }}"
                   target="_blank"
                   class="flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs
                          text-gray-300 hover:text-white transition"
                   style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1)">
                    📄 {{ ucfirst(str_replace('_', ' ', $doc->type)) }}
                </a>
                @endforeach
            </div>
            @endif

        </div>
        @endforeach
    </div>

    <div class="mt-4">{{ $providers->links() }}</div>

    @else
    <div class="card p-20 text-center">
        <span class="text-6xl block mb-4">🎉</span>
        <h3 class="text-xl font-bold text-white mb-2">All caught up!</h3>
        <p class="text-gray-400">No pending provider verifications.</p>
    </div>
    @endif

</div>
@endsection