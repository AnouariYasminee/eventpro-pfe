@php
$links = [
    ['route' => 'admin.dashboard',         'label' => 'Dashboard',     'icon' => '📊'],
    ['route' => 'admin.users.index',       'label' => 'Users',         'icon' => '👥'],
    ['route' => 'admin.categories.index',  'label' => 'Categories',    'icon' => '🗂️'],
    ['route' => 'admin.providers.pending', 'label' => 'Verifications', 'icon' => '✅'],
    ['route' => 'admin.moderation.index',  'label' => 'Moderation',    'icon' => '🛡️'],
    ['route' => 'admin.reports.index',     'label' => 'Reports',       'icon' => '🚨'],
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