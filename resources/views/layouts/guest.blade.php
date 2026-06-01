<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'EventPro') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0A0A0F] font-sans antialiased">

    {{-- Animated background orbs --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full opacity-20 blur-3xl animate-pulse"
             style="background: radial-gradient(circle, #7C3AED, transparent)"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 rounded-full opacity-20 blur-3xl animate-pulse"
             style="background: radial-gradient(circle, #EC4899, transparent); animation-delay: 1s;"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96
                    rounded-full opacity-10 blur-3xl animate-pulse"
             style="background: radial-gradient(circle, #F97316, transparent); animation-delay: 2s;"></div>
    </div>

    <div class="min-h-screen flex flex-col items-center justify-center py-12 px-4 relative z-10">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex flex-col items-center gap-3 mb-10">
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl shadow-lg"
                 style="background: linear-gradient(135deg, #7C3AED, #EC4899, #F97316)">
                🎯
            </div>
            <span class="text-2xl font-black tracking-tight">
                <span class="gradient-text">Event</span><span class="text-white">Pro</span>
            </span>
        </a>

        {{-- Card --}}
        <div class="w-full max-w-md relative">
            {{-- Gradient border effect --}}
            <div class="absolute inset-0 rounded-2xl opacity-50 blur-sm"
                 style="background: linear-gradient(135deg, #7C3AED, #EC4899, #F97316)"></div>
            <div class="relative bg-[#111118] border border-white/10 rounded-2xl p-8 shadow-2xl">
                {{ $slot }}
            </div>
        </div>

    </div>
</body>
</html>