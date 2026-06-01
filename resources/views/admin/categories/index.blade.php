@extends('layouts.app')
@section('title', 'Categories')

@section('content')
<div class="max-w-5xl mx-auto">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-black text-white">Categories</h1>
            <p class="text-gray-400 mt-1">Manage event service categories</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn-primary">
            + New Category
        </a>
    </div>

    <div class="card overflow-hidden">
        <table class="w-full">
            <thead>
                <tr style="border-bottom:1px solid rgba(255,255,255,0.05)">
                    <th class="text-left p-4 text-xs uppercase tracking-wide text-gray-500">Icon</th>
                    <th class="text-left p-4 text-xs uppercase tracking-wide text-gray-500">Name</th>
                    <th class="text-left p-4 text-xs uppercase tracking-wide text-gray-500">Slug</th>
                    <th class="text-left p-4 text-xs uppercase tracking-wide text-gray-500">Services</th>
                    <th class="text-left p-4 text-xs uppercase tracking-wide text-gray-500">Status</th>
                    <th class="text-left p-4 text-xs uppercase tracking-wide text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr style="border-bottom:1px solid rgba(255,255,255,0.03)"
                    class="hover:bg-white/2 transition">
                    <td class="p-4 text-2xl">{{ $cat->icon }}</td>
                    <td class="p-4 font-semibold text-white">{{ $cat->name }}</td>
                    <td class="p-4 text-gray-500 text-sm font-mono">{{ $cat->slug }}</td>
                    <td class="p-4 text-gray-400 text-sm">{{ $cat->services_count ?? 0 }}</td>
                    <td class="p-4">
                        @if($cat->is_active)
                            <span class="px-2 py-1 rounded-full text-xs font-semibold"
                                  style="background:rgba(16,185,129,0.15); color:#10b981">
                                Active
                            </span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-semibold"
                                  style="background:rgba(239,68,68,0.15); color:#ef4444">
                                Inactive
                            </span>
                        @endif
                    </td>
                    <td class="p-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.categories.edit', $cat) }}"
                               class="text-xs px-3 py-1.5 rounded-lg border border-white/10
                                      text-gray-400 hover:text-white hover:border-purple-500/50 transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.categories.destroy', $cat) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this category?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="text-xs px-3 py-1.5 rounded-lg border
                                               border-red-500/30 text-red-400
                                               hover:bg-red-500/10 transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-16 text-center text-gray-500">
                        No categories yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $categories->links() }}</div>

</div>
@endsection