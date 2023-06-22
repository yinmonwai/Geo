@props(['value'])

<label {{ $attributes->merge(['class' => 'text-gray-600 text-sm font-arial font-semibold']) }}>
    {{ $value ?? $slot }}
</label>
