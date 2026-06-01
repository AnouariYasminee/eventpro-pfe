@extends('layouts.app')
@section('title', 'Edit Category')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="mb-8">
        <a href="{{ route('admin.categories.index') }}"
           class="text-sm text-gray-400 hover:text-white transition">
            ← Back to Categories
        </a>
        <h1 class="text-3xl font-black text-white mt-2">
            Edit — {{ $category->name }}
        </h1>
    </div>

    <form action="{{ route('admin.categories.update', $category) }}"
          method="POST">
        @csrf @method('PUT')

        <div class="card p-6 space-y-4">

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Icon</label>
                    <input type="text" name="icon"
                           value="{{ old('icon', $category->icon) }}"
                           class="input-field text-2xl text-center" maxlength="5">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        Name <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="name"
                           value="{{ old('name', $category->name) }}"
                           class="input-field" required>
                    @error('name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                <textarea name="description" rows="3"
                          class="input-field resize-none">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Sort Order</label>
                    <input type="number" name="sort_order"
                           value="{{ old('sort_order', $category->sort_order) }}"
                           class="input-field" min="0">
                </div>
                <div class="flex items-center gap-3 pt-6">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1"
                           id="is_active" class="w-4 h-4 accent-purple-500"
                           {{ $category->is_active ? 'checked' : '' }}>
                    <label for="is_active" class="text-sm text-gray-300">Active</label>
                </div>
            </div>

        </div>

        <div class="flex justify-between mt-6">
            <form action="{{ route('admin.categories.destroy', $category) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this category?')">
                @csrf @method('DELETE')
                <button type="submit"
                        class="px-6 py-2.5 rounded-full border border-red-500/30
                               text-red-400 text-sm font-semibold hover:bg-red-500/10 transition">
                    🗑️ Delete
                </button>
            </form>
            <button type="submit" class="btn-primary px-8">
                💾 Save Changes
            </button>
        </div>

    </form>
</div>
@endsection