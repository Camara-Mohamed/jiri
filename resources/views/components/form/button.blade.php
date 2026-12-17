@props([
    'type' => 'button',
    'variant' => 'primary'
])

@php
    $variants = [
        'primary' => 'bg-c-green text-c-white hover:bg-c-green/90',
        'secondary' => 'bg-c-white text-c-green border-c-green hover:bg-bg-light',
        'danger' => 'bg-c-alert text-c-white outline-c-alert hover:bg-c-alert/90',

        // TODO : loading, success, fall (icons)
    ];
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->class([
        'inline-flex items-center justify-center gap-2 rounded-2xl px-4 py-3 text-sm font-semibold my-transition
         cursor-pointer border',
        $variants[$variant] ?? $variants['primary'],
    ]) }}
>
    {{ $slot }}
</button>
