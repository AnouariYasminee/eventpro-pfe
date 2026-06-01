@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-black text-white">Notifications 🔔</h1>
            <p class="text-gray-400 mt-1">All your recent alerts</p>
        </div>

        <form action="{{ route('notifications.markRead') }}" method="POST">
            @csrf
            <button type="submit" class="btn-outline text-sm px-4 py-2">
                ✓ Mark all read
            </button>
        </form>
    </div>

    @if($notifications->count() > 0)
        <div class="space-y-2">

            @foreach($notifications as $notif)
                @php
                    $data = is_string($notif->data)
                        ? json_decode($notif->data, true)
                        : $notif->data;

                    $icons = [
                        'new_reservation'       => '📅',
                        'reservation_accepted'  => '✅',
                        'reservation_rejected'  => '❌',
                        'reservation_completed' => '🎉',
                        'payment_paid'          => '💳',
                        'new_review'            => '⭐',
                        'publication_approved'  => '✅',
                        'publication_rejected'  => '❌',
                        'publication_flagged'   => '🚨',
                        'account_verified'      => '✅',
                        'account_rejected'      => '❌',
                        'moderation_alert'      => '🛡️',
                        'new_message'           => '💬',
                    ];

                    $icon = $icons[$notif->type] ?? '🔔';

                    $url = '#';

                   if (isset($data['reservation_id'])) {

    if (auth()->user()->role === 'provider') {

        $url = route('provider.reservations.index');

    } else {

        $url = route('client.reservations.show', $data['reservation_id']);

    }

} elseif (isset($data['publication_id'])) {

    $url = route('provider.publications.index');

}
                @endphp

                <a href="{{ $url }}" class="block">
                    <div class="card p-4 flex items-start gap-4 transition hover:scale-[1.01]
                        {{ $notif->read_at ? 'opacity-70' : '' }}"
                        style="{{ !$notif->read_at
                            ? 'border-color:rgba(168,85,247,0.3); background:rgba(168,85,247,0.05)'
                            : '' }}">

                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl flex-shrink-0"
                             style="background:linear-gradient(135deg,rgba(124,58,237,0.2),rgba(236,72,153,0.1))">
                            {{ $icon }}
                        </div>

                        <div class="flex-1 min-w-0">
                            <p class="text-white text-sm leading-relaxed">
                                {{ $data['message'] ?? 'Notification' }}
                            </p>
                            <p class="text-gray-500 text-xs mt-1">
                                {{ $notif->created_at->diffForHumans() }}
                            </p>
                        </div>

                        @if(!$notif->read_at)
                            <div class="w-2.5 h-2.5 rounded-full flex-shrink-0 mt-1"
                                 style="background:linear-gradient(135deg,#A855F7,#EC4899)">
                            </div>
                        @endif

                    </div>
                </a>

            @endforeach

        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>

    @else
        <div class="card p-20 text-center">
            <span class="text-6xl block mb-4">🔔</span>
            <h3 class="text-xl font-bold text-white mb-2">No notifications yet</h3>
            <p class="text-gray-400">
                You'll receive notifications for reservations, messages, and reviews.
            </p>
        </div>
    @endif

</div>
@endsection