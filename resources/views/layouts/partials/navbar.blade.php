<nav class="fixed top-0 left-0 right-0 z-50 h-16 border-b border-white/5"
     style="background: rgba(10,10,15,0.85); backdrop-filter: blur(20px);">
    <div class="max-w-screen-xl mx-auto px-4 h-full flex items-center justify-between">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-lg"
                 style="background: linear-gradient(135deg, #7C3AED, #EC4899, #F97316)">
                🎯
            </div>
            <span class="text-lg font-black tracking-tight">
                <span class="gradient-text">Event</span><span class="text-white">Pro</span>
            </span>
        </a>

        {{-- Search --}}
        <div class="hidden md:flex flex-1 max-w-sm mx-8">
            <form action="{{ route('search') }}" method="GET" class="w-full relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                </svg>
                <input type="text" name="q"
                    placeholder="Search photographers, DJs..."
                    value="{{ request('q') }}"
                    class="input-field pl-9 py-2 text-sm">
            </form>
        </div>

        {{-- Right --}}
        <div class="flex items-center gap-3">
            @guest
                <a href="{{ route('login') }}"
                   class="text-sm text-gray-400 hover:text-white transition">Login</a>
                <a href="{{ route('register') }}" class="btn-primary text-xs px-4 py-2">
                    Get Started
                </a>
            @else
                {{-- ✅ Notifications avec badge dynamique --}}
                <div class="relative" x-data="notifApp()" x-init="init()">
                    <button @click="open = !open; markAllRead()"
                            class="relative w-9 h-9 flex items-center justify-center
                                   rounded-xl border border-white/10 text-gray-400
                                   hover:text-white hover:border-purple-500/50 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002
                                     6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6
                                     8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4
                                     17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span x-show="count > 0"
                              x-text="count > 9 ? '9+' : count"
                              class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1
                                     text-xs font-bold text-white rounded-full flex
                                     items-center justify-center"
                              style="background:linear-gradient(135deg,#EC4899,#F97316)">
                        </span>
                    </button>

                    {{-- Dropdown --}}
                    <div x-show="open"
                         @click.away="open = false"
                         x-transition
                         class="absolute right-0 mt-2 w-80 rounded-2xl border border-white/10
                                shadow-2xl z-50 overflow-hidden"
                         style="background:#111118">

                        <div class="flex items-center justify-between px-4 py-3
                                    border-b border-white/5">
                            <p class="font-semibold text-white text-sm">Notifications</p>
                            <a href="{{ route('notifications.index') }}"
                               class="text-xs" style="color:#A855F7">View all</a>
                        </div>

                        <div class="max-h-72 overflow-y-auto">
                            <template x-if="notifications.length === 0">
                                <div class="text-center py-8 text-gray-500 text-sm">
                                    No notifications yet 🔔
                                </div>
                            </template>

                            <template x-for="notif in notifications" :key="notif.id">
                                <div class="flex items-start gap-3 px-4 py-3
                                            hover:bg-white/5 transition
                                            border-b border-white/5"
                                     :style="!notif.read_at
                                        ? 'background:rgba(168,85,247,0.05)' : ''">
                                    <div class="w-8 h-8 rounded-full flex items-center
                                                justify-content:center text-sm flex-shrink-0"
                                         style="background:linear-gradient(135deg,
                                                rgba(124,58,237,0.3),rgba(236,72,153,0.2));
                                                display:flex; align-items:center;
                                                justify-content:center;">
                                        <span x-text="getIcon(notif.type)"></span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-white text-xs leading-relaxed"
                                           x-text="notif.data?.message ?? 'Notification'">
                                        </p>
                                        <p class="text-gray-500 text-xs mt-1"
                                           x-text="timeAgo(notif.created_at)"></p>
                                    </div>
                                    <div x-show="!notif.read_at"
                                         class="w-2 h-2 rounded-full flex-shrink-0 mt-1"
                                         style="background:#A855F7"></div>
                                </div>
                            </template>
                        </div>

                    </div>
                </div>

                {{-- Avatar dropdown --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                            class="flex items-center gap-2 focus:outline-none">
                        <div class="p-0.5 rounded-full"
                             style="background: linear-gradient(135deg, #7C3AED, #EC4899, #F97316)">
                            <img src="{{ auth()->user()->avatar
                                        ? asset('storage/' . auth()->user()->avatar)
                                        : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=1a1a2e&color=a855f7' }}"
                                 class="w-8 h-8 rounded-full object-cover block"
                                 alt="{{ auth()->user()->name }}">
                        </div>
                    </button>

                    <div x-show="open" @click.away="open = false" x-transition
                         class="absolute right-0 mt-2 w-52 rounded-2xl border border-white/10
                                shadow-2xl py-2 z-50"
                         style="background: #111118">
                        <div class="px-4 py-3 border-b border-white/5">
                            <p class="text-sm font-semibold text-white truncate">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-xs capitalize mt-0.5"
                               style="background: linear-gradient(135deg, #A855F7, #EC4899);
                                      -webkit-background-clip: text;
                                      -webkit-text-fill-color: transparent;">
                                {{ auth()->user()->role }}
                            </p>
                        </div>
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-300
                                  hover:text-white hover:bg-white/5 transition">
                            📊 Dashboard
                        </a>
                        <a href="{{ route('notifications.index') }}"
                           class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-300
                                  hover:text-white hover:bg-white/5 transition">
                            🔔 Notifications
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-2 px-4 py-2.5
                                           text-sm text-red-400 hover:bg-white/5 transition">
                                🚪 Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endguest
        </div>
    </div>
</nav>