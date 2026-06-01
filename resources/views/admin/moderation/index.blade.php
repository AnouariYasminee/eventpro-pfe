@extends('layouts.app')
@section('title', 'Content Moderation')

@section('content')
<div class="max-w-6xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">Content Moderation 🛡️</h1>
        <p class="text-gray-400 mt-1">
            Review AI-flagged and pending publications
        </p>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-1 mb-6 p-1 rounded-xl w-fit"
         style="background:rgba(255,255,255,0.05)">
        <button onclick="showTab('flagged')" id="tab-flagged"
                class="tab-btn px-5 py-2 rounded-lg text-sm font-semibold transition">
            🚨 Flagged ({{ $flagged->total() }})
        </button>
        <button onclick="showTab('pending')" id="tab-pending"
                class="tab-btn px-5 py-2 rounded-lg text-sm font-semibold transition">
            ⏳ Pending ({{ $pending->total() }})
        </button>
    </div>

    {{-- Flagged publications --}}
    <div id="content-flagged">
        @if($flagged->count() > 0)
        <div class="space-y-4">
            @foreach($flagged as $pub)
            @include('admin.moderation._publication-card', ['pub' => $pub])
            @endforeach
        </div>
        @else
        <div class="card p-16 text-center">
            <span class="text-5xl block mb-3">🎉</span>
            <p class="text-gray-400">No flagged publications!</p>
        </div>
        @endif
    </div>

    {{-- Pending publications --}}
    <div id="content-pending" style="display:none">
        @if($pending->count() > 0)
        <div class="space-y-4">
            @foreach($pending as $pub)
            @include('admin.moderation._publication-card', ['pub' => $pub])
            @endforeach
        </div>
        @else
        <div class="card p-16 text-center">
            <span class="text-5xl block mb-3">✅</span>
            <p class="text-gray-400">No pending publications!</p>
        </div>
        @endif
    </div>

</div>

<script>
function showTab(tab) {
    ['flagged', 'pending'].forEach(t => {
        document.getElementById('content-' + t).style.display = t === tab ? 'block' : 'none';
        const btn = document.getElementById('tab-' + t);
        if (t === tab) {
            btn.style.background = 'linear-gradient(135deg,#7C3AED,#EC4899)';
            btn.style.color = 'white';
        } else {
            btn.style.background = '';
            btn.style.color = '#9ca3af';
        }
    });
}
showTab('flagged');
</script>
@endsection