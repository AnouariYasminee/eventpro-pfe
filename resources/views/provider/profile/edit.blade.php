@extends('layouts.app')
@section('title', 'Provider Profile')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">My Provider Profile</h1>
        <p class="text-gray-400 mt-1">Complete your profile to attract more clients</p>

        {{-- Verification status badge --}}
        @if($profile)
            @php
                $statusConfig = [
                    'pending'  => ['bg' => 'rgba(247,151,30,0.15)', 'color' => '#F97316', 'icon' => '⏳', 'label' => 'Pending Verification'],
                    'verified' => ['bg' => 'rgba(16,185,129,0.15)', 'color' => '#10b981', 'icon' => '✅', 'label' => 'Verified Provider'],
                    'rejected' => ['bg' => 'rgba(239,68,68,0.15)',  'color' => '#ef4444', 'icon' => '❌', 'label' => 'Verification Rejected'],
                ];
                $s = $statusConfig[$profile->status] ?? $statusConfig['pending'];
            @endphp
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold mt-2"
                 style="background:{{ $s['bg'] }}; color:{{ $s['color'] }}">
                {{ $s['icon'] }} {{ $s['label'] }}
            </div>
        @endif
    </div>

    <form action="{{ route('provider.profile.update') }}" method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Avatar --}}
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">Profile Photo</h2>
            <div class="flex items-center gap-6">
                <div class="p-0.5 rounded-full"
                     style="background:linear-gradient(135deg,#7C3AED,#EC4899,#F97316)">
                    <img id="avatar-preview"
                         src="{{ auth()->user()->avatar
                                ? asset('storage/' . auth()->user()->avatar)
                                : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=1a1a2e&color=a855f7&size=128' }}"
                         class="w-24 h-24 rounded-full object-cover block"
                         alt="Avatar">
                </div>
                <div>
                    <label for="avatar" class="btn-outline cursor-pointer text-sm px-4 py-2">
                        📷 Change Photo
                    </label>
                    <input type="file" id="avatar" name="avatar"
                           accept="image/*" class="hidden"
                           onchange="previewAvatar(this)">
                    <p class="text-xs text-gray-500 mt-2">JPG, PNG, WEBP — max 2MB</p>
                    @error('avatar')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Business Info --}}
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">Business Information</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        Full Name <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="name"
                           value="{{ old('name', auth()->user()->name) }}"
                           class="input-field" required>
                    @error('name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        Business Name <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="business_name"
                           value="{{ old('business_name', $profile?->business_name) }}"
                           class="input-field" required placeholder="Your business name">
                    @error('business_name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Phone</label>
                    <input type="tel" name="phone"
                           value="{{ old('phone', auth()->user()->phone) }}"
                           class="input-field" placeholder="+212 6XX XXX XXX">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">City</label>
                    <input type="text" name="city"
                           value="{{ old('city', $profile?->city) }}"
                           class="input-field" placeholder="Casablanca">
                    @error('city')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-300 mb-1">Address</label>
                    <input type="text" name="address"
                           value="{{ old('address', $profile?->address) }}"
                           class="input-field" placeholder="Your business address">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-300 mb-1">Website</label>
                    <input type="url" name="website"
                           value="{{ old('website', $profile?->website) }}"
                           class="input-field" placeholder="https://yourwebsite.com">
                    @error('website')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-300 mb-1">Bio</label>
                    <textarea name="bio" rows="4"
                              class="input-field resize-none"
                              placeholder="Describe your services, experience, and expertise...">{{ old('bio', $profile?->bio) }}</textarea>
                    @error('bio')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Social Links --}}
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">Social Media</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        📸 Instagram
                    </label>
                    <input type="url" name="social_links[instagram]"
                           value="{{ old('social_links.instagram', $profile?->social_links['instagram'] ?? '') }}"
                           class="input-field" placeholder="https://instagram.com/...">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        👥 Facebook
                    </label>
                    <input type="url" name="social_links[facebook]"
                           value="{{ old('social_links.facebook', $profile?->social_links['facebook'] ?? '') }}"
                           class="input-field" placeholder="https://facebook.com/...">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        🎵 TikTok
                    </label>
                    <input type="url" name="social_links[tiktok]"
                           value="{{ old('social_links.tiktok', $profile?->social_links['tiktok'] ?? '') }}"
                           class="input-field" placeholder="https://tiktok.com/...">
                </div>
            </div>
        </div>

        {{-- Verification Documents --}}
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-1">Verification Documents</h2>
            <p class="text-gray-400 text-sm mb-4">
                Upload ID card or business license for account verification
            </p>

            {{-- Existing docs --}}
            @if($docs->count() > 0)
            <div class="mb-4 space-y-2">
                @foreach($docs as $doc)
                <div class="flex items-center justify-between p-3 rounded-xl"
                     style="background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.07)">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">📄</span>
                        <div>
                            <p class="text-sm text-white capitalize">{{ str_replace('_', ' ', $doc->type) }}</p>
                            <p class="text-xs text-gray-500">{{ $doc->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                    @php
                        $docStatus = [
                            'pending'  => ['color' => '#F97316', 'label' => '⏳ Pending'],
                            'approved' => ['color' => '#10b981', 'label' => '✅ Approved'],
                            'rejected' => ['color' => '#ef4444', 'label' => '❌ Rejected'],
                        ][$doc->status];
                    @endphp
                    <span class="text-xs font-semibold" style="color:{{ $docStatus['color'] }}">
                        {{ $docStatus['label'] }}
                    </span>
                </div>
                @endforeach
            </div>
            @endif

            {{-- Upload --}}
            <label for="documents"
                   class="flex flex-col items-center justify-center gap-3 p-8 rounded-xl
                          cursor-pointer transition border-2 border-dashed"
                   style="border-color:rgba(168,85,247,0.3)"
                   id="drop-zone">
                <span class="text-4xl">📁</span>
                <div class="text-center">
                    <p class="text-white font-medium">Click to upload documents</p>
                    <p class="text-gray-400 text-sm">PDF, JPG, PNG — max 5MB each</p>
                </div>
                <input type="file" id="documents" name="documents[]"
                       multiple accept=".pdf,.jpg,.jpeg,.png" class="hidden"
                       onchange="showFileNames(this)">
            </label>
            <div id="file-names" class="mt-2 text-sm text-gray-400"></div>
            @error('documents.*')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit --}}
        <div class="flex justify-end">
            <button type="submit" class="btn-primary px-8">
                💾 Save Profile
            </button>
        </div>

    </form>
</div>

<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('avatar-preview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function showFileNames(input) {
    const container = document.getElementById('file-names');
    const files = Array.from(input.files);
    container.innerHTML = files.map(f =>
        `<span class="inline-block px-2 py-0.5 rounded mr-1 mb-1 text-xs"
               style="background:rgba(168,85,247,0.15); color:#A855F7">
            📄 ${f.name}
        </span>`
    ).join('');
}

// Drag & drop highlight
const dropZone = document.getElementById('drop-zone');
dropZone.addEventListener('dragover', e => {
    e.preventDefault();
    dropZone.style.borderColor = '#A855F7';
    dropZone.style.background = 'rgba(168,85,247,0.05)';
});
dropZone.addEventListener('dragleave', () => {
    dropZone.style.borderColor = 'rgba(168,85,247,0.3)';
    dropZone.style.background = '';
});
</script>
@endsection