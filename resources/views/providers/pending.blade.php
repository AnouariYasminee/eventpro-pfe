@extends('layouts.app')
@section('title', 'Account Pending')

@section('content')
<div class="max-w-lg mx-auto mt-20 text-center">
    <div class="bg-gray-900 border border-yellow-700/40 rounded-2xl p-10">
        <span class="text-6xl block mb-6">⏳</span>
        <h1 class="text-2xl font-bold text-white mb-3">Account Under Review</h1>
        <p class="text-gray-400 mb-6">
            Your provider account is currently being reviewed by our team.
            You will be notified by email once your account is verified.
        </p>
        <div class="bg-yellow-900/20 border border-yellow-700/50 rounded-xl p-4 text-sm text-yellow-300">
            ⚠️ This usually takes 24–48 hours.
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit"
                    class="text-sm text-red-400 hover:text-red-300 transition">
                Logout
            </button>
        </form>
    </div>
</div>
@endsection