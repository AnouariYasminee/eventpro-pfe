@extends('layouts.app')
@section('title', 'Publication')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('provider.publications.index') }}"
           class="text-sm text-gray-400 hover:text-white transition">
            ← Back to Publications
        </a>
        <a href="{{ route('provider.publications.edit', $publication) }}"
           class="btn-outline text-sm px-4 py-2">Edit</a>
    </div>

    <div class="card overflow-hidden">

        {{-- Media --}}
        @if($publication->media && count($publication->media) > 0)
        <div class="grid {{ count($publication->media) > 1 ? 'grid-cols-2' : 'grid-cols-1' }} gap-1">
            @foreach($publication->media as $media)
            <div class="{{ count($publication->media) === 1 ? 'aspect-video' : 'aspect-square' }}">
                @if(str_contains($media, '.mp4') || str_contains($media, '.mov'))
                    <video src="{{ asset('storage/' . $media) }}"
                           class="w-full h-full object-cover" controls></video>
                @else
                    <img src="{{ asset('storage/' . $media) }}"
                         class="w-full h-full object-cover" alt="">
                @endif
            </div>
            @endforeach
        </div>
        @endif

        {{-- Info --}}
        <div class="p-6">

            {{-- Status --}}
            @php
                $statusConfig = [
                    'approved' => ['bg' => 'rgba(16,185,129,0.15)',  'color' => '#10b981', 'icon' => '✅', 'label' => 'Live on Feed'],
                    'pending'  => ['bg' => 'rgba(249,115,22,0.15)',  'color' => '#F97316', 'icon' => '⏳', 'label' => 'AI Reviewing...'],
                    'flagged'  => ['bg' => 'rgba(239,68,68,0.15)',   'color' => '#ef4444', 'icon' => '🚨', 'label' => 'Under Admin Review'],
                    'rejected' => ['bg' => 'rgba(107,114,128,0.15)', 'color' => '#6b7280', 'icon' => '❌', 'label' => 'Rejected'],
                ][$publication->status];
            @endphp
            <div class="flex items-center gap-3 mb-4">
                <span class="px-3 py-1.5 rounded-full text-sm font-semibold"
                      style="background:{{ $statusConfig['bg'] }}; color:{{ $statusConfig['color'] }}">
                    {{ $statusConfig['icon'] }} {{ $statusConfig['label'] }}
                </span>
                @if($publication->ai_moderated)
                    <span class="text-xs text-gray-500">🤖 AI moderated</span>
                @endif
            </div>

            @if($publication->ai_moderation_notes)
            <div class="p-3 rounded-xl mb-4 text-sm"
                 style="background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.07)">
                <p class="text-gray-400 text-xs font-semibold mb-1">AI Notes:</p>
                <p class="text-gray-300">{{ $publication->ai_moderation_notes }}</p>
            </div>
            @endif

            @if($publication->category)
            <span class="text-xs font-semibold px-2 py-1 rounded-full"
                  style="background:rgba(168,85,247,0.15); color:#A855F7">
                {{ $publication->category->icon }} {{ $publication->category->name }}
            </span>
            @endif

            @if($publication->caption)
            <p class="text-gray-300 mt-3 leading-relaxed">{{ $publication->caption }}</p>
            @endif

            <div class="flex items-center gap-4 mt-4 pt-4 border-t border-white/5
                        text-sm text-gray-500">
                <span>❤️ {{ $publication->likes_count }} likes</span>
                <span>💬 {{ $publication->comments_count }} comments</span>
                <span>👁️ {{ $publication->views_count }} views</span>
                <span class="ml-auto text-xs">{{ $publication->created_at->format('d M Y') }}</span>
            </div>
        </div>
    </div>

</div>
@endsection