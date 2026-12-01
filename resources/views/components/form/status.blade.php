@props(['message' => null])

@php
    $text = $message ?? session('status');
@endphp

@if ($text)
    <div role="status" {{ $attributes->class(['rounded-2xl bg-green-50 px-4 py-3 text-sm text-green-800']) }}>
        {{ $text }}
    </div>
@endif
