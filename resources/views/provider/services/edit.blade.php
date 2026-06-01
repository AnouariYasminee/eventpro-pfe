@extends('layouts.app')
@section('title', 'Edit Service')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-8">
        <a href="{{ route('provider.services.show', $service) }}"
           class="text-sm text-gray-400 hover:text-white transition">
            ← Back to Service
        </a>
        <h1 class="text-3xl font-black text-white mt-2">Edit Service</h1>
    </div>

    <form action="{{ route('provider.services.update', $service) }}"
          method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="card p-6 mb-6 space-y-4">
            <h2 class="text-lg font-bold text-white">Service Information</h2>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Category</label>
                <select name="category_id" class="input-field" required>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                            {{ $service->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->icon }} {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Title</label>
                <input type="text" name="title"
                       value="{{ old('title', $service->title) }}"
                       class="input-field" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                <textarea name="description" rows="5"
                          class="input-field resize-none" required>{{ old('description', $service->description) }}</textarea>
            </div>

        </div>

        <div class="card p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">Pricing</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Pricing Type</label>
                    <select name="pricing_type" class="input-field">
                        @foreach(['fixed','hourly','package','on_request'] as $type)
                        <option value="{{ $type }}"
                                {{ $service->pricing_type == $type ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_',' ',$type)) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Price (MAD)</label>
                    <input type="number" name="price"
                           value="{{ old('price', $service->price) }}"
                           class="input-field" min="0" step="0.01">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Duration (hours)</label>
                    <input type="number" name="duration_hours"
                           value="{{ old('duration_hours', $service->duration_hours) }}"
                           class="input-field" min="1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Max Guests</label>
                    <input type="number" name="max_guests"
                           value="{{ old('max_guests', $service->max_guests) }}"
                           class="input-field" min="1">
                </div>
            </div>
        </div>

        <div class="card p-6 mb-6 space-y-4">
            <h2 class="text-lg font-bold text-white">Details</h2>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">
                    Cancellation Policy
                </label>
                <textarea name="cancellation_policy" rows="3"
                          class="input-field resize-none">{{ old('cancellation_policy', $service->cancellation_policy) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Tags</label>
                <input type="text" name="tags"
                       value="{{ old('tags', $service->tags ? implode(', ', $service->tags) : '') }}"
                       class="input-field" placeholder="wedding, outdoor, luxury">
            </div>

            <div class="flex items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1"
                       id="is_active" class="w-4 h-4 accent-purple-500"
                       {{ $service->is_active ? 'checked' : '' }}>
                <label for="is_active" class="text-sm text-gray-300">
                    Service is active
                </label>
            </div>
        </div>

        {{-- Existing gallery --}}
        @if($service->gallery && count($service->gallery) > 0)
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">Current Gallery</h2>
            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                @foreach($service->gallery as $img)
                <div class="aspect-square rounded-xl overflow-hidden">
                    <img src="{{ asset('storage/' . $img) }}"
                         class="w-full h-full object-cover" alt="">
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Add more photos --}}
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-2">Add More Photos</h2>
            <label for="gallery"
                   class="flex flex-col items-center justify-center gap-2 p-6
                          rounded-xl cursor-pointer border-2 border-dashed transition"
                   style="border-color:rgba(168,85,247,0.3)">
                <span class="text-3xl">📸</span>
                <p class="text-gray-400 text-sm">Click to upload more photos</p>
                <input type="file" id="gallery" name="gallery[]"
                       multiple accept="image/*" class="hidden">
            </label>
        </div>

        <div class="flex justify-between">
            <form action="{{ route('provider.services.destroy', $service) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this service permanently?')">
                @csrf @method('DELETE')
                <button type="submit"
                        class="px-6 py-2.5 rounded-full border border-red-500/30
                               text-red-400 text-sm font-semibold hover:bg-red-500/10 transition">
                    🗑️ Delete Service
                </button>
            </form>
            <button type="submit" class="btn-primary px-8">
                💾 Save Changes
            </button>
        </div>

    </form>
</div>
@endsection