@props(['href'])

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'text-green-700 underline hover:text-green-800 rounded-sm my-transition',
    ]) }}
>
    {{ $slot }}
</a>
