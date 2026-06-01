@extends('layouts.app')
@section('title', 'Publications')

@section('content')
<div class="max-w-5xl mx-auto">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-black text-white">My Publications</h1>
            <p class="text-gray-400 mt-1">Manage your portfolio posts</p>
        </div>
        <a href="{{ route('provider.publications.create') }}" class="btn-primary">
            + New Post
        </a>
    </div>

    @if($publications->count() > 0)

    {{-- Stats bar --}}
    <div class="grid grid-cols-4 gap-3 mb-6">
        @php
            $statuses = [
                'approved' => ['label' => 'Live',    'color' => '#10b981', 'bg' => 'rgba(16,185,129,0.1)'],
                'pending'  => ['label' => 'Pending', 'color' => '#F97316', 'bg' => 'rgba(249,115,22,0.1)'],
                'flagged'  => ['label' => 'Flagged', 'color' => '#ef4444', 'bg' => 'rgba(239,68,68,0.1)'],
                'rejected' => ['label' => 'Rejected','color' => '#6b7280', 'bg' => 'rgba(107,114,128,0.1)'],
            ];
        @endphp
        @foreach($statuses as $status => $config)
        @php $count = $publications->where('status', $status)->count(); @endphp
        <div class="card p-3 text-center">
            <p class="text-2xl font-black" style="color:{{ $config['color'] }}">{{ $count }}</p>
            <p class="text-xs text-gray-400">{{ $config['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
        @foreach($publications as $pub)
        <div class="card overflow-hidden group relative">
            {{-- Media --}}
            <div class="aspect-square relative overflow-hidden">
                @if($pub->media && count($pub->media) > 0)
                    <img src="{{ asset('storage/' . $pub->media[0]) }}"
                         class="w-full h-full object-cover group-hover:scale-105
                                transition duration-500"
                         alt="">
                    @if(count($pub->media) > 1)
                    <div class="absolute top-2 right-2 bg-black/60 text-white
                                text-xs px-2 py-0.5 rounded-full">
                        +{{ count($pub->media) - 1 }}
                    </div>
                    @endif
                @else
                    <div class="w-full h-full flex items-center justify-center text-4xl"
                         style="background:rgba(168,85,247,0.1)">
                        📸
                    </div>
                @endif

                {{-- Overlay on hover --}}
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100
                            transition flex items-center justify-center gap-3">
                    <a href="{{ route('provider.publications.show', $pub) }}"
                       class="text-white bg-white/20 hover:bg-white/30 px-3 py-1.5
                              rounded-full text-xs font-semibold transition">
                        View
                    </a>
                    <a href="{{ route('provider.publications.edit', $pub) }}"
                       class="text-white bg-white/20 hover:bg-white/30 px-3 py-1.5
                              rounded-full text-xs font-semibold transition">
                        Edit
                    </a>
                </div>
            </div>

            {{-- Status badge --}}
            @php
                $sConfig = [
                    'approved' => ['color' => '#10b981', 'bg' => 'rgba(16,185,129,0.9)',  'icon' => '✅'],
                    'pending'  => ['color' => '#fff',    'bg' => 'rgba(249,115,22,0.9)',  'icon' => '⏳'],
                    'flagged'  => ['color' => '#fff',    'bg' => 'rgba(239,68,68,0.9)',   'icon' => '🚨'],
                    'rejected' => ['color' => '#fff',    'bg' => 'rgba(107,114,128,0.9)','icon' => '❌'],
                ][$pub->status] ?? ['color' => '#fff', 'bg' => 'rgba(0,0,0,0.5)', 'icon' => '?'];
            @endphp
            <div class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-xs font-bold"
                 style="background:{{ $sConfig['bg'] }}; color:{{ $sConfig['color'] }}">
                {{ $sConfig['icon'] }} {{ ucfirst($pub->status) }}
            </div>

            {{-- Info --}}
            <div class="p-3">
                @if($pub->category)
                <p class="text-xs text-gray-500 mb-1">{{ $pub->category->icon }} {{ $pub->category->name }}</p>
                @endif
                <p class="text-sm text-gray-300 line-clamp-2">
                    {{ $pub->caption ?? 'No caption' }}
                </p>
                <div class="flex items-center gap-3 mt-2 text-xs text-gray-500">
                    <span>❤️ {{ $pub->likes_count }}</span>
                    <span>💬 {{ $pub->comments_count }}</span>
                    <span class="ml-auto">{{ $pub->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $publications->links() }}</div>

    @else
    <div class="card p-16 text-center">
        <span class="text-6xl block mb-4">📸</span>
        <h3 class="text-xl font-bold text-white mb-2">No publications yet</h3>
        <p class="text-gray-400 mb-6">Share your work to attract more clients</p>
        <a href="{{ route('provider.publications.create') }}" class="btn-primary">
            + Create First Post
        </a>
    </div>
    @endif

</div>
@endsection