@props(['name', 'label', 'checked' => false])

<div class="flex items-center gap-2">
    <input
        id="{{ $name }}"
        type="checkbox"
        name="{{ $name }}"
        @checked(old($name, $checked))
        {{ $attributes->class([
            'size-4 rounded border-gray-400 accent-green-700 my-transition',
        ]) }}
    >
    <label for="{{ $name }}" class="text-sm text-gray-600">{{ $label }}</label>
</div>
