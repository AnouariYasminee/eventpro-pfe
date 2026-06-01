<aside class="fixed left-0 top-16 bottom-0 w-64 hidden lg:flex flex-col
              border-r border-white/5 py-6 px-3 z-40 overflow-y-auto"
       style="background: rgba(10,10,15,0.95); backdrop-filter: blur(20px);">

    @php /** @var \App\Models\User $user */ $user = auth()->user(); @endphp

    {{-- User card --}}
    <div class="mx-1 mb-6 p-3 rounded-2xl border border-white/5"
         style="background: linear-gradient(135deg, rgba(124,58,237,0.15), rgba(236,72,153,0.1))">
        <div class="flex items-center gap-3">
            <div class="p-0.5 rounded-full flex-shrink-0"
                 style="background: linear-gradient(135deg, #7C3AED, #EC4899, #F97316)">
                <img src="{{ $user->avatar
                            ? asset('storage/' . $user->avatar)
                            : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=1a1a2e&color=a855f7' }}"
                     class="w-9 h-9 rounded-full object-cover block"
                     alt="{{ $user->name }}">
            </div>
            <div class="overflow-hidden">
                <p class="text-sm font-semibold text-white truncate">{{ $user->name }}</p>
                <p class="text-xs capitalize"
                   style="background: linear-gradient(135deg, #A855F7, #EC4899);
                          -webkit-background-clip: text;
                          -webkit-text-fill-color: transparent;">
                    {{ $user->role }}
                </p>
            </div>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="flex flex-col gap-1 flex-1">
        @if($user->role === 'client')
            @include('layouts.partials.sidebar-client')
        @elseif($user->role === 'provider')
            @include('layouts.partials.sidebar-provider')
        @elseif($user->role === 'admin')
            @include('layouts.partials.sidebar-admin')
        @endif
    </nav>

    {{-- Logout --}}
    <div class="pt-4 border-t border-white/5">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl
                           text-sm font-medium text-gray-500 hover:text-red-400
                           hover:bg-red-500/10 transition">
                🚪 Logout
            </button>
        </form>
    </div>
</aside>