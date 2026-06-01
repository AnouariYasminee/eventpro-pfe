@php
$links = [
    ['route' => 'provider.dashboard',          'label' => 'Dashboard',    'icon' => '🏠'],
    ['route' => 'provider.services.index',     'label' => 'My Services',  'icon' => '🎯'],
    ['route' => 'provider.publications.index', 'label' => 'Publications', 'icon' => '📸'],
    ['route' => 'provider.reservations.index', 'label' => 'Reservations', 'icon' => '📅'],
    ['route' => 'chat.index',                  'label' => 'Messages',     'icon' => '💬'],
    ['route' => 'provider.reviews.index',      'label' => 'Reviews',      'icon' => '⭐'],
    ['route' => 'provider.profile.edit',       'label' => 'My Profile',   'icon' => '👤'],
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