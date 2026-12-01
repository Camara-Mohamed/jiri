@props(['for', 'required' => false])

<label for="{{ $for }}" {{ $attributes->class(['text-sm font-semibold text-black']) }}>
    {{ $slot }}
    @if ($required)
        <abbr title="Requis" class="text-red-600 no-underline">*</abbr>
    @endif
</label>
