@props(['value', 'for' => null])
<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-gray-300 mb-1']) }}
       @if($for) for="{{ $for }}" @endif>
    {{ $value ?? $slot }}
</label>