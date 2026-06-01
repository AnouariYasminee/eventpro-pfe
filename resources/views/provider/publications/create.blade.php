@extends('layouts.app')
@section('title', 'New Publication')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="mb-8">
        <a href="{{ route('provider.publications.index') }}"
           class="text-sm text-gray-400 hover:text-white transition">
            ← Back to Publications
        </a>
        <h1 class="text-3xl font-black text-white mt-2">New Publication</h1>
        <p class="text-gray-400 mt-1">
            Share your work — AI will review it automatically
        </p>
    </div>

    {{-- AI notice --}}
    <div class="mb-6 p-4 rounded-xl flex items-start gap-3"
         style="background:rgba(168,85,247,0.1); border:1px solid rgba(168,85,247,0.2)">
        <span class="text-2xl">🤖</span>
        <div>
            <p class="text-white text-sm font-semibold">AI Moderation Active</p>
            <p class="text-gray-400 text-xs mt-0.5">
                Your publication will be automatically analyzed. Approved content
                appears on the feed instantly. Flagged content goes to admin review.
            </p>
        </div>
    </div>

    <form action="{{ route('provider.publications.store') }}" method="POST"
          enctype="multipart/form-data">
        @csrf

        {{-- Media upload --}}
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-2">Media</h2>

            {{-- Media type --}}
            <div class="flex gap-3 mb-4">
                @foreach(['image' => '🖼️ Image', 'video' => '🎥 Video', 'carousel' => '📱 Carousel'] as $val => $label)
                <label class="flex items-center gap-2 px-4 py-2 rounded-xl cursor-pointer
                              border transition has-[:checked]:border-purple-500
                              has-[:checked]:bg-purple-500/10 border-white/10">
                    <input type="radio" name="media_type" value="{{ $val }}"
                           class="accent-purple-500"
                           {{ old('media_type', 'image') === $val ? 'checked' : '' }}>
                    <span class="text-sm text-gray-200">{{ $label }}</span>
                </label>
                @endforeach
            </div>

            {{-- Upload zone --}}
            <label for="media"
                   class="flex flex-col items-center justify-center gap-3 p-10
                          rounded-xl cursor-pointer border-2 border-dashed transition"
                   style="border-color:rgba(168,85,247,0.3)"
                   id="drop-zone">
                <span class="text-5xl" id="upload-icon">📸</span>
                <div class="text-center">
                    <p class="text-white font-semibold">Click to upload media</p>
                    <p class="text-gray-400 text-sm">Images or videos — max 10MB each</p>
                </div>
                <input type="file" id="media" name="media[]"
                       multiple accept="image/*,video/*" class="hidden"
                       onchange="previewMedia(this)" required>
            </label>

            {{-- Preview --}}
            <div id="media-preview" class="grid grid-cols-3 gap-3 mt-4"></div>

            @error('media.*')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Caption + Details --}}
        <div class="card p-6 mb-6 space-y-4">
            <h2 class="text-lg font-bold text-white">Details</h2>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Caption</label>
                <textarea name="caption" rows="4"
                          class="input-field resize-none"
                          placeholder="Describe your work, event type, location...">{{ old('caption') }}</textarea>
                @error('caption')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Category</label>
                    <select name="category_id" class="input-field">
                        <option value="">Select category</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                                {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        Link to Service
                    </label>
                    <select name="service_id" class="input-field">
                        <option value="">No service linked</option>
                        @foreach($services as $service)
                        <option value="{{ $service->id }}"
                                {{ old('service_id') == $service->id ? 'selected' : '' }}>
                            {{ $service->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('provider.publications.index') }}" class="btn-outline">
                Cancel
            </a>
            <button type="submit" class="btn-primary px-8">
                🚀 Submit Publication
            </button>
        </div>

    </form>
</div>

<script>
function previewMedia(input) {
    const container = document.getElementById('media-preview');
    container.innerHTML = '';
    Array.from(input.files).forEach(file => {
        const div = document.createElement('div');
        div.className = 'aspect-square rounded-xl overflow-hidden relative';
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => {
                div.innerHTML = `<img src="${e.target.result}"
                                      class="w-full h-full object-cover">`;
                container.appendChild(div);
            };
            reader.readAsDataURL(file);
        } else {
            div.innerHTML = `<div class="w-full h-full flex items-center justify-center
                                        text-3xl" style="background:rgba(168,85,247,0.1)">
                                🎥<p class="text-xs text-gray-400 mt-1 absolute bottom-2 left-0 right-0 text-center">${file.name.substring(0,15)}...</p>
                             </div>`;
            container.appendChild(div);
        }
    });
}
</script>
@endsection