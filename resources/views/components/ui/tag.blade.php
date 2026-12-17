@props([
    'variant' => 'neutral',
])

@php
    $variants = [
        'primary' => 'bg-c-green text-c-white',
        'success' => 'bg-c-sucess-light text-c-sucess',
        'warning' => 'bg-c-warn-light text-c-warn',
        'danger' => 'bg-c-alert-light text-c-alert',
        'info' => 'bg-c-info-light text-c-info',
        'neutral' => 'bg-c-none-light text-c-none',

        // TODO : associer les status ('done' = 'success', 'upcoming' = 'warning', ...)
    ];
@endphp

<span {{ $attributes->class([
    'inline-flex w-fit items-center rounded-2xl px-2 py-1 text-xs font-semibold',
    $variants[$variant] ?? $variants['primary'],
]) }}>
    {{ $slot }}
</span>
