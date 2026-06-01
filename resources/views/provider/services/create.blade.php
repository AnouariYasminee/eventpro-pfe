@extends('layouts.app')
@section('title', 'New Service')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-8">
        <a href="{{ route('provider.services.index') }}"
           class="text-sm text-gray-400 hover:text-white transition">
            ← Back to Services
        </a>
        <h1 class="text-3xl font-black text-white mt-2">Create New Service</h1>
    </div>

    <form action="{{ route('provider.services.store') }}" method="POST"
          enctype="multipart/form-data">
        @csrf

        {{-- Basic Info --}}
        <div class="card p-6 mb-6 space-y-4">
            <h2 class="text-lg font-bold text-white">Service Information</h2>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">
                    Category <span class="text-red-400">*</span>
                </label>
                <select name="category_id" class="input-field" required>
                    <option value="">Select a category</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                            {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->icon }} {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">
                    Title <span class="text-red-400">*</span>
                </label>
                <input type="text" name="title"
                       value="{{ old('title') }}"
                       class="input-field" required
                       placeholder="e.g. Professional Wedding Photography">
                @error('title')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">
                    Description <span class="text-red-400">*</span>
                </label>
                <textarea name="description" rows="5"
                          class="input-field resize-none" required
                          placeholder="Describe your service in detail...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Pricing --}}
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">Pricing</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        Pricing Type <span class="text-red-400">*</span>
                    </label>
                    <select name="pricing_type" class="input-field" required>
                        <option value="fixed"      {{ old('pricing_type') == 'fixed'      ? 'selected' : '' }}>Fixed Price</option>
                        <option value="hourly"     {{ old('pricing_type') == 'hourly'     ? 'selected' : '' }}>Per Hour</option>
                        <option value="package"    {{ old('pricing_type') == 'package'    ? 'selected' : '' }}>Package</option>
                        <option value="on_request" {{ old('pricing_type') == 'on_request' ? 'selected' : '' }}>On Request</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        Price (MAD)
                    </label>
                    <input type="number" name="price"
                           value="{{ old('price') }}"
                           class="input-field" min="0" step="0.01"
                           placeholder="Leave empty for on request">
                    @error('price')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        Duration (hours)
                    </label>
                    <input type="number" name="duration_hours"
                           value="{{ old('duration_hours') }}"
                           class="input-field" min="1"
                           placeholder="e.g. 4">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        Max Guests
                    </label>
                    <input type="number" name="max_guests"
                           value="{{ old('max_guests') }}"
                           class="input-field" min="1"
                           placeholder="e.g. 200">
                </div>

            </div>
        </div>

        {{-- Details --}}
        <div class="card p-6 mb-6 space-y-4">
            <h2 class="text-lg font-bold text-white">Additional Details</h2>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">
                    Cancellation Policy
                </label>
                <textarea name="cancellation_policy" rows="3"
                          class="input-field resize-none"
                          placeholder="e.g. Free cancellation up to 7 days before the event...">{{ old('cancellation_policy') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">
                    Tags
                    <span class="text-gray-500 font-normal">(comma separated)</span>
                </label>
                <input type="text" name="tags"
                       value="{{ old('tags') }}"
                       class="input-field"
                       placeholder="e.g. wedding, outdoor, luxury">
            </div>

        </div>

        {{-- Gallery --}}
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-2">Gallery</h2>
            <p class="text-gray-400 text-sm mb-4">Upload photos of your work</p>

            <label for="gallery"
                   class="flex flex-col items-center justify-center gap-3 p-8
                          rounded-xl cursor-pointer transition border-2 border-dashed"
                   style="border-color:rgba(168,85,247,0.3)">
                <span class="text-4xl">📸</span>
                <div class="text-center">
                    <p class="text-white font-medium">Click to upload photos</p>
                    <p class="text-gray-400 text-sm">JPG, PNG, WEBP — max 3MB each</p>
                </div>
                <input type="file" id="gallery" name="gallery[]"
                       multiple accept="image/*" class="hidden"
                       onchange="previewImages(this)">
            </label>

            <div id="image-previews"
                 class="grid grid-cols-3 sm:grid-cols-4 gap-3 mt-4"></div>

            @error('gallery.*')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('provider.services.index') }}" class="btn-outline">
                Cancel
            </a>
            <button type="submit" class="btn-primary px-8">
                🚀 Publish Service
            </button>
        </div>

    </form>
</div>

<script>
function previewImages(input) {
    const container = document.getElementById('image-previews');
    container.innerHTML = '';
    Array.from(input.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const div = document.createElement('div');
            div.className = 'relative aspect-square rounded-xl overflow-hidden';
            div.innerHTML = `<img src="${e.target.result}"
                                  class="w-full h-full object-cover">`;
            container.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endsection