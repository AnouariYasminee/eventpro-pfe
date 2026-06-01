@extends('layouts.app')
@section('title', 'Account Pending')

@section('content')
<div class="max-w-lg mx-auto mt-20 text-center">

    <div class="card p-10 relative overflow-hidden">

        {{-- Gradient glow --}}
        <div class="absolute inset-0 opacity-10"
             style="background:linear-gradient(135deg,#7C3AED,#EC4899,#F97316)"></div>

        <div class="relative">
            <div class="w-20 h-20 rounded-2xl flex items-center justify-center
                        text-4xl mx-auto mb-6"
                 style="background:linear-gradient(135deg,rgba(124,58,237,0.3),rgba(236,72,153,0.2))">
                ⏳
            </div>

            <h1 class="text-2xl font-black text-white mb-3">
                Account Under Review
            </h1>

            <p class="text-gray-400 mb-6 text-sm leading-relaxed">
                Your provider account is being reviewed by our team.
                You will be notified by email once your account is verified.
            </p>

            <div class="p-4 rounded-xl text-sm mb-6"
                 style="background:rgba(247,151,30,0.1); border:1px solid rgba(247,151,30,0.3); color:#F97316">
                ⚠️ This usually takes <strong>24–48 hours</strong>
            </div>

            {{-- Complete profile CTA --}}
            <a href="{{ route('provider.profile.edit') }}"
               class="btn-primary w-full justify-center mb-4">
                📝 Complete My Profile
            </a>

            <a href="{{ route('provider.dashboard') }}"
               class="btn-outline w-full justify-center mb-6">
                🏠 Go to Dashboard
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="text-sm text-gray-500 hover:text-red-400 transition">
                    Logout
                </button>
            </form>
        </div>
    </div>

</div>
@endsection