<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Name --}}
        <div>
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" name="name" type="text"
                class="mt-1 block w-full" :value="old('name')"
                required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Email --}}
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email"
                class="mt-1 block w-full" :value="old('email')"
                required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Phone --}}
        <div class="mt-4">
            <x-input-label for="phone" :value="__('Phone (optional)')" />
            <x-text-input id="phone" name="phone" type="tel"
                class="mt-1 block w-full" :value="old('phone')" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        {{-- Role --}}
        {{-- Role selection --}}
<div class="mt-4">
    <x-input-label :value="__('I want to')" />
    <div class="mt-2 grid grid-cols-2 gap-3">

        <label class="flex items-center justify-center gap-2 p-3 border-2
                      border-gray-700 rounded-xl cursor-pointer transition
                      has-[:checked]:border-purple-500
                      has-[:checked]:bg-purple-500/10">
            <input type="radio" name="role" value="client"
                   class="accent-purple-500"
                   {{ old('role', 'client') === 'client' ? 'checked' : '' }}>
            <span class="text-sm font-medium text-gray-200">🎉 Book Services</span>
        </label>

        <label class="flex items-center justify-center gap-2 p-3 border-2
                      border-gray-700 rounded-xl cursor-pointer transition
                      has-[:checked]:border-pink-500
                      has-[:checked]:bg-pink-500/10">
            <input type="radio" name="role" value="provider"
                   class="accent-pink-500"
                   {{ old('role') === 'provider' ? 'checked' : '' }}>
            <span class="text-sm font-medium text-gray-200">🎯 Offer Services</span>
        </label>

    </div>
    @error('role')
        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

        {{-- Password --}}
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" name="password" type="password"
                class="mt-1 block w-full"
                required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Confirm Password --}}
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" name="password_confirmation"
                type="password" class="mt-1 block w-full"
                required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <a class="underline text-sm text-gray-400 hover:text-gray-200 transition"
               href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>
            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>