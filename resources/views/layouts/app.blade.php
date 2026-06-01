<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'EventPro') }} — @yield('title', 'Home')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0A0A0F] font-sans antialiased">

    {{-- Background orbs --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-60 -left-60 w-[500px] h-[500px] rounded-full opacity-10 blur-3xl"
             style="background: radial-gradient(circle, #7C3AED, transparent)"></div>
        <div class="absolute -bottom-60 -right-60 w-[500px] h-[500px] rounded-full opacity-10 blur-3xl"
             style="background: radial-gradient(circle, #EC4899, transparent)"></div>
    </div>

    <div class="relative z-10">
        @include('layouts.partials.navbar')

        <div class="flex">
            @auth
                @include('layouts.partials.sidebar')
            @endauth

            <main class="flex-1 min-h-screen @auth lg:ml-64 @endauth pt-16">
                @include('layouts.partials.flash')
                <div class="p-6 max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
@auth
<script>
function notifApp() {
    return {
        open: false,
        count: 0,
        notifications: [],

        async init() {
            await this.fetchNotifications();
            // Refresh toutes les 30 secondes
            setInterval(() => this.fetchNotifications(), 30000);
        },

        async fetchNotifications() {
            try {
                const res = await fetch('/notifications/unread-count', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                this.count = data.count;

                // Charger les dernières notifications
                const res2 = await fetch('/notifications/recent', {
                    headers: { 'Accept': 'application/json' }
                });
                if (res2.ok) {
                    const data2 = await res2.json();
                    this.notifications = data2.notifications ?? [];
                }
            } catch(e) {}
        },

        async markAllRead() {
            this.count = 0;
            try {
                await fetch('/notifications/mark-read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                });
            } catch(e) {}
        },

        getIcon(type) {
            const icons = {
                'new_reservation'      : '📅',
                'reservation_accepted' : '✅',
                'reservation_rejected' : '❌',
                'reservation_completed': '🎉',
                'payment_paid'         : '💳',
                'new_review'           : '⭐',
                'publication_approved' : '✅',
                'publication_flagged'  : '🚨',
                'account_verified'     : '✅',
                'moderation_alert'     : '🛡️',
                'new_message'          : '💬',
            };
            return icons[type] ?? '🔔';
        },

        timeAgo(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr);
            const now = new Date();
            const diff = Math.floor((now - date) / 1000);
            if (diff < 60)  return 'Just now';
            if (diff < 3600) return Math.floor(diff/60) + 'm ago';
            if (diff < 86400) return Math.floor(diff/3600) + 'h ago';
            return Math.floor(diff/86400) + 'd ago';
        }
    }
}
</script>
@endauth
@stack('scripts')

</body>
</html>