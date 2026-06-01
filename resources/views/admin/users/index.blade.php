@extends('layouts.app')
@section('title', 'User Management')

@section('content')
<div class="max-w-6xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">User Management 👥</h1>
        <p class="text-gray-400 mt-1">Manage all platform users</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        @foreach([
            ['label' => 'Total',     'value' => $stats['total'],     'color' => '#A855F7'],
            ['label' => 'Clients',   'value' => $stats['clients'],   'color' => '#EC4899'],
            ['label' => 'Providers', 'value' => $stats['providers'], 'color' => '#F97316'],
            ['label' => 'Banned',    'value' => $stats['banned'],    'color' => '#ef4444'],
        ] as $s)
        <div class="card p-4 text-center">
            <p class="text-2xl font-black" style="color:{{ $s['color'] }}">{{ $s['value'] }}</p>
            <p class="text-gray-400 text-xs mt-1">{{ $s['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Search --}}
    <form method="GET" class="mb-4">
        <div class="flex gap-3">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Search by name or email..."
                   class="input-field flex-1">
            <select name="role" class="input-field w-40">
                <option value="">All Roles</option>
                <option value="client"   {{ request('role') === 'client'   ? 'selected' : '' }}>Client</option>
                <option value="provider" {{ request('role') === 'provider' ? 'selected' : '' }}>Provider</option>
                <option value="admin"    {{ request('role') === 'admin'    ? 'selected' : '' }}>Admin</option>
            </select>
            <button type="submit" class="btn-primary px-6">Filter</button>
        </div>
    </form>

    {{-- Table --}}
    <div class="card overflow-hidden">
        <table class="w-full">
            <thead>
                <tr style="border-bottom:1px solid rgba(255,255,255,0.05)">
                    <th class="text-left p-4 text-xs uppercase tracking-wide text-gray-500">User</th>
                    <th class="text-left p-4 text-xs uppercase tracking-wide text-gray-500">Role</th>
                    <th class="text-left p-4 text-xs uppercase tracking-wide text-gray-500">Status</th>
                    <th class="text-left p-4 text-xs uppercase tracking-wide text-gray-500">Joined</th>
                    <th class="text-left p-4 text-xs uppercase tracking-wide text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr style="border-bottom:1px solid rgba(255,255,255,0.03)"
                    class="hover:bg-white/2 transition">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $user->avatar
                                        ? asset('storage/' . $user->avatar)
                                        : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=1a1a2e&color=a855f7&size=40' }}"
                                 class="w-9 h-9 rounded-full object-cover flex-shrink-0"
                                 alt="">
                            <div>
                                <p class="text-white text-sm font-medium">{{ $user->name }}</p>
                                <p class="text-gray-500 text-xs">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-4">
                        <span class="text-xs px-2 py-1 rounded-full font-semibold capitalize"
                              style="{{ match($user->role) {
                                'admin'    => 'background:rgba(168,85,247,0.15); color:#A855F7',
                                'provider' => 'background:rgba(236,72,153,0.15); color:#EC4899',
                                default    => 'background:rgba(249,115,22,0.15); color:#F97316',
                              } }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="p-4">
                        @if($user->is_banned)
                            <span class="text-xs px-2 py-1 rounded-full"
                                  style="background:rgba(239,68,68,0.15); color:#ef4444">
                                🚫 Banned
                            </span>
                        @elseif($user->is_active)
                            <span class="text-xs px-2 py-1 rounded-full"
                                  style="background:rgba(16,185,129,0.15); color:#10b981">
                                ✅ Active
                            </span>
                        @else
                            <span class="text-xs px-2 py-1 rounded-full"
                                  style="background:rgba(107,114,128,0.15); color:#6b7280">
                                Inactive
                            </span>
                        @endif
                    </td>
                    <td class="p-4 text-gray-500 text-sm">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="p-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.users.show', $user) }}"
                               class="text-xs px-3 py-1.5 rounded-lg border border-white/10
                                      text-gray-400 hover:text-white transition">
                                View
                            </a>

                            @if(!$user->isAdmin())
                            @if($user->is_banned)
                            <form action="{{ route('admin.users.unban', $user) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="text-xs px-3 py-1.5 rounded-lg border transition"
                                        style="border-color:rgba(16,185,129,0.3);
                                               color:#10b981">
                                    Unban
                                </button>
                            </form>
                            @else
                            <form action="{{ route('admin.users.ban', $user) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="text-xs px-3 py-1.5 rounded-lg border transition"
                                        style="border-color:rgba(239,68,68,0.3);
                                               color:#ef4444">
                                    Ban
                                </button>
                            </form>
                            @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-16 text-center text-gray-500">
                        No users found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>

</div>
@endsection
