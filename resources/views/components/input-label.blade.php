@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-[#d0d0d0]']) }}>
    {{ $value ?? $slot }}
</label>
