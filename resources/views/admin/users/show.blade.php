@extends('layouts.app')
@section('title', 'User — ' . $user->name)

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}"
           class="text-sm text-gray-400 hover:text-white transition">
            ← Back to Users
        </a>
    </div>

    {{-- Profile card --}}
    <div class="card p-6 mb-6">
        <div class="flex items-center gap-5">
            <div class="p-0.5 rounded-full"
                 style="background:linear-gradient(135deg,#7C3AED,#EC4899,#F97316)">
                <img src="{{ $user->avatar
                            ? asset('storage/' . $user->avatar)
                            : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=1a1a2e&color=a855f7&size=80' }}"
                     class="w-20 h-20 rounded-full object-cover block"
                     alt="{{ $user->name }}">
            </div>
            <div class="flex-1">
                <h1 class="text-2xl font-black text-white">{{ $user->name }}</h1>
                <p class="text-gray-400">{{ $user->email }}</p>
                <div class="flex gap-2 mt-2">
                    <span class="text-xs px-2 py-1 rounded-full font-semibold capitalize"
                          style="background:rgba(168,85,247,0.15); color:#A855F7">
                        {{ $user->role }}
                    </span>
                    @if($user->is_banned)
                    <span class="text-xs px-2 py-1 rounded-full"
                          style="background:rgba(239,68,68,0.15); color:#ef4444">
                        🚫 Banned
                    </span>
                    @endif
                </div>
            </div>
            <div class="flex gap-2">
                @if(!$user->isAdmin())
                @if($user->is_banned)
                <form action="{{ route('admin.users.unban', $user) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-outline text-sm px-4 py-2">
                        ✅ Unban
                    </button>
                </form>
                @else
                <form action="{{ route('admin.users.ban', $user) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="px-4 py-2 rounded-full border text-sm font-semibold transition"
                            style="border-color:rgba(239,68,68,0.3); color:#ef4444">
                        🚫 Ban
                    </button>
                </form>
                @endif
                @endif
            </div>
        </div>
    </div>

    {{-- Info grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        @foreach([
            ['label' => 'Phone',      'value' => $user->phone ?? '—'],
            ['label' => 'Joined',     'value' => $user->created_at->format('d M Y')],
            ['label' => 'Last Login', 'value' => $user->last_login_at?->diffForHumans() ?? '—'],
            ['label' => 'Reservations','value' => $user->clientReservations->count() + $user->providerReservations->count()],
        ] as $info)
        <div class="card p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">{{ $info['label'] }}</p>
            <p class="text-white font-semibold mt-1">{{ $info['value'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Provider profile --}}
    @if($user->providerProfile)
    <div class="card p-6 mb-6">
        <h2 class="font-bold text-white mb-3">Provider Profile</h2>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500">Business Name</p>
                <p class="text-white">{{ $user->providerProfile->business_name }}</p>
            </div>
            <div>
                <p class="text-gray-500">Status</p>
                <span class="font-semibold"
                      style="{{ match($user->providerProfile->status) {
                        'verified' => 'color:#10b981',
                        'rejected' => 'color:#ef4444',
                        default    => 'color:#F97316',
                      } }}">
                    {{ ucfirst($user->providerProfile->status) }}
                </span>
            </div>
            <div>
                <p class="text-gray-500">Rating</p>
                <p class="text-white">
                    {{ number_format($user->providerProfile->rating_avg, 1) }}★
                    ({{ $user->providerProfile->review_count }} reviews)
                </p>
            </div>
            <div>
                <p class="text-gray-500">City</p>
                <p class="text-white">{{ $user->providerProfile->city ?? '—' }}</p>
            </div>
        </div>

        @if($user->providerProfile->status === 'pending')
        <div class="flex gap-3 mt-4">
            <form action="{{ route('admin.providers.verify', $user->providerProfile) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="btn-primary text-sm px-5 py-2">
                    ✅ Verify Account
                </button>
            </form>
            <form action="{{ route('admin.providers.reject', $user->providerProfile) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="reason" value="Does not meet requirements.">
                <button type="submit"
                        class="px-5 py-2 rounded-full border text-sm font-semibold transition"
                        style="border-color:rgba(239,68,68,0.3); color:#ef4444">
                    ❌ Reject
                </button>
            </form>
        </div>
        @endif
    </div>
    @endif

</div>
@endsection
