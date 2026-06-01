@extends('layouts.app')
@section('title', 'New Reservation')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-8">
        <a href="{{ url()->previous() }}"
           class="text-sm text-gray-400 hover:text-white transition">
            ← Back
        </a>
        <h1 class="text-3xl font-black text-white mt-2">New Reservation</h1>
        <p class="text-gray-400 mt-1">Fill in the details for your event</p>
    </div>

    {{-- Service card --}}
    @if($service)
    <div class="card p-5 mb-6 flex items-center gap-4">
        <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0">
            @if($service->gallery && count($service->gallery) > 0)
                <img src="{{ asset('storage/' . $service->gallery[0]) }}"
                     class="w-full h-full object-cover" alt="">
            @else
                <div class="w-full h-full flex items-center justify-center text-2xl"
                     style="background:rgba(168,85,247,0.1)">🎯</div>
            @endif
        </div>
        <div>
            <p class="text-xs text-purple-400 mb-1">
                {{ $service->category->icon ?? '' }} {{ $service->category->name ?? '' }}
            </p>
            <h3 class="font-bold text-white">{{ $service->title }}</h3>
            <p class="text-sm text-gray-400">
                by {{ $service->provider->business_name }}
                @if($service->price)
                    · <span class="gradient-text font-bold">
                        {{ number_format($service->price, 0) }} MAD
                      </span>
                @endif
            </p>
        </div>
    </div>
    @endif

    <form action="{{ route('client.reservations.store') }}" method="POST">
        @csrf

        @if($service)
            <input type="hidden" name="service_id" value="{{ $service->id }}">
        @else
        <div class="card p-6 mb-6">
            <label class="block text-sm font-medium text-gray-300 mb-1">
                Service ID <span class="text-red-400">*</span>
            </label>
            <input type="number" name="service_id"
                   value="{{ old('service_id') }}"
                   class="input-field" required>
            @error('service_id')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        @endif

        {{-- Event details --}}
        <div class="card p-6 mb-6 space-y-4">
            <h2 class="text-lg font-bold text-white">Event Details</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        Event Date <span class="text-red-400">*</span>
                    </label>
                    <input type="date" name="event_date"
                           value="{{ old('event_date') }}"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           class="input-field" required>
                    @error('event_date')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">
                        Event Time <span class="text-red-400">*</span>
                    </label>
                    <input type="time" name="event_time"
                           value="{{ old('event_time', '18:00') }}"
                           class="input-field" required>
                    @error('event_time')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">
                    Event Address <span class="text-red-400">*</span>
                </label>
                <input type="text" name="event_address"
                       value="{{ old('event_address') }}"
                       class="input-field" required
                       placeholder="Full address of the event venue">
                @error('event_address')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">
                    Number of Guests
                </label>
                <input type="number" name="guest_count"
                       value="{{ old('guest_count') }}"
                       class="input-field" min="1"
                       placeholder="Expected number of guests">
                @error('guest_count')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">
                    Additional Notes
                </label>
                <textarea name="notes" rows="3"
                          class="input-field resize-none"
                          placeholder="Any special requirements or additional info...">{{ old('notes') }}</textarea>
            </div>
        </div>

        {{-- Payment method --}}
        <div class="card p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">Payment Method</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach([
                    ['value' => 'online',       'icon' => '💳', 'label' => 'Online Payment',    'desc' => 'Pay now securely'],
                    ['value' => 'cash',          'icon' => '💵', 'label' => 'Cash',               'desc' => 'Pay at the event'],
                    ['value' => 'face_to_face',  'icon' => '🤝', 'label' => 'Face to Face',       'desc' => 'Pay when you meet'],
                ] as $method)
                <label class="flex flex-col items-center gap-2 p-4 rounded-xl
                              cursor-pointer border-2 transition text-center
                              has-[:checked]:border-purple-500
                              has-[:checked]:bg-purple-500/10 border-white/10">
                    <input type="radio" name="payment_method"
                           value="{{ $method['value'] }}"
                           class="hidden"
                           {{ old('payment_method', 'cash') === $method['value'] ? 'checked' : '' }}>
                    <span class="text-3xl">{{ $method['icon'] }}</span>
                    <span class="text-sm font-semibold text-white">{{ $method['label'] }}</span>
                    <span class="text-xs text-gray-400">{{ $method['desc'] }}</span>
                </label>
                @endforeach
            </div>
            @error('payment_method')
                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- Summary --}}
        @if($service && $service->price)
        <div class="card p-5 mb-6"
             style="background:linear-gradient(135deg,rgba(124,58,237,0.15),rgba(236,72,153,0.1));
                    border-color:rgba(168,85,247,0.3)">
            <div class="flex items-center justify-between">
                <span class="text-gray-300">Total Amount</span>
                <span class="text-2xl font-black gradient-text">
                    {{ number_format($service->price, 0) }} MAD
                </span>
            </div>
        </div>
        @endif

        <div class="flex justify-end gap-3">
            <a href="{{ url()->previous() }}" class="btn-outline">Cancel</a>
            <button type="submit" class="btn-primary px-8">
                📅 Confirm Reservation
            </button>
        </div>

    </form>
</div>
@endsection