@php
$links = [
    ['route' => 'client.dashboard',         'label' => 'Dashboard',       'icon' => '🏠'],
    ['route' => 'feed',                      'label' => 'Explore Feed',    'icon' => '✨'],
    ['route' => 'search',                    'label' => 'Find Services',   'icon' => '🔍'],
    ['route' => 'client.reservations.index', 'label' => 'My Reservations', 'icon' => '📅'],
    ['route' => 'chat.index',               'label' => 'Messages',         'icon' => '💬'],
    ['route' => 'client.profile.edit',       'label' => 'My Profile',      'icon' => '👤'],
    ['route' => 'notifications.index', 'label' => 'Notifications', 'icon' => '🔔'],
];
@endphp
@foreach($links as $link)
    @php $active = request()->routeIs($link['route'] . '*'); @endphp
    <a href="{{ route($link['route']) }}"
       class="sidebar-link {{ $active ? 'active' : '' }}">
        <span class="text-lg leading-none">{{ $link['icon'] }}</span>
        {{ $link['label'] }}
    </a>
@endforeach