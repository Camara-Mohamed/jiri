@props(['type' => 'button', 'variant' => 'primary'])

@php
    $variants = [
        'primary' => 'bg-green-700 text-white hover:bg-green-800',
        'secondary' => 'bg-white text-black border border-gray-300 hover:border-gray-400',
        // TODO : loading, error, success
    ];
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->class([
        'inline-flex items-center justify-center px-4 py-3 rounded-2xl text-sm font-semibold',
        'transition duration-300 ease-(--ease-spring)',
        $variants[$variant] ?? $variants['primary'],
    ]) }}
>
    {{ $slot }}
</button>
