@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="max-w-3xl mx-auto">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">My Profile</h1>
        <p class="text-gray-400 mt-1">Update your personal information</p>
    </div>

    <form action="{{ route('client.profile.update') }}" method="POST"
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
                    <label for="avatar"
                           class="btn-outline cursor-pointer text-sm px-4 py-2">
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

        {{-- Personal Info --}}
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">Personal Information</h2>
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
                    <label class="block text-sm font-medium text-gray-300 mb-1">Phone</label>
                    <input type="tel" name="phone"
                           value="{{ old('phone', auth()->user()->phone) }}"
                           class="input-field" placeholder="+212 6XX XXX XXX">
                    @error('phone')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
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

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Date of Birth</label>
                    <input type="date" name="date_of_birth"
                           value="{{ old('date_of_birth', $profile?->date_of_birth?->format('Y-m-d')) }}"
                           class="input-field">
                    @error('date_of_birth')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-300 mb-1">Address</label>
                    <input type="text" name="address"
                           value="{{ old('address', $profile?->address) }}"
                           class="input-field" placeholder="Your full address">
                    @error('address')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-300 mb-1">Bio</label>
                    <textarea name="bio" rows="3"
                              class="input-field resize-none"
                              placeholder="Tell us about yourself...">{{ old('bio', $profile?->bio) }}</textarea>
                    @error('bio')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Submit --}}
        <div class="flex justify-end">
            <button type="submit" class="btn-primary px-8">
                💾 Save Changes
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
</script>
@endsection