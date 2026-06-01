<div class="card p-5 flex gap-5">

    {{-- Thumbnail --}}
    <div class="w-24 h-24 flex-shrink-0 rounded-xl overflow-hidden">
        @if($pub->media && count($pub->media) > 0)
            <img src="{{ asset('storage/' . $pub->media[0]) }}"
                 class="w-full h-full object-cover" alt="">
        @else
            <div class="w-full h-full flex items-center justify-center text-2xl"
                 style="background:rgba(168,85,247,0.1)">📸</div>
        @endif
    </div>

    {{-- Info --}}
    <div class="flex-1">
        <div class="flex items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <img src="{{ $pub->provider->user->avatar
                                ? asset('storage/' . $pub->provider->user->avatar)
                                : 'https://ui-avatars.com/api/?name=' . urlencode($pub->provider->user->name) . '&background=1a1a2e&color=a855f7' }}"
                         class="w-6 h-6 rounded-full" alt="">
                    <span class="text-sm font-semibold text-white">
                        {{ $pub->provider->business_name }}
                    </span>
                    <span class="text-xs text-gray-500">
                        {{ $pub->created_at->diffForHumans() }}
                    </span>
                </div>

                <p class="text-gray-300 text-sm line-clamp-2 mb-2">
                    {{ $pub->caption ?? 'No caption' }}
                </p>

                @if($pub->ai_moderation_notes)
                <div class="flex items-start gap-2 p-2 rounded-lg"
                     style="background:rgba(239,68,68,0.1)">
                    <span class="text-xs">🤖</span>
                    <p class="text-xs text-red-300">{{ $pub->ai_moderation_notes }}</p>
                </div>
                @endif
            </div>

            {{-- Actions --}}
            <div class="flex flex-col gap-2 flex-shrink-0">
                <form action="{{ route('admin.moderation.approve', $pub) }}"
                      method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="w-full px-4 py-1.5 rounded-lg text-xs font-semibold
                                   transition"
                            style="background:rgba(16,185,129,0.2); color:#10b981;
                                   border:1px solid rgba(16,185,129,0.3)">
                        ✅ Approve
                    </button>
                </form>

                <form action="{{ route('admin.moderation.reject', $pub) }}"
                      method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="reason" value="Rejected by admin after review.">
                    <button type="submit"
                            class="w-full px-4 py-1.5 rounded-lg text-xs font-semibold
                                   transition"
                            style="background:rgba(239,68,68,0.2); color:#ef4444;
                                   border:1px solid rgba(239,68,68,0.3)">
                        ❌ Reject
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>