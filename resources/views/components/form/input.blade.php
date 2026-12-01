@props([
    'label'    => null,
    'name'     => null,
    'type'     => 'text',
    'required' => false,
])

<div class="flex flex-col gap-2">
    @if($label)
        <label for="{{ $name }}" class="text-sm font-semibold text-black">
            {{ $label }}@if($required)<abbr title="Requis" class="text-red-600 no-underline"> *</abbr>@endif
        </label>
    @endif

    <input
        id="{{ $name }}"
        type="{{ $type }}"
        name="{{ $name }}"
        @unless($type === 'password') value="{{ old($name) }}" @endunless

        {{-- TODO : mettre autocomplete sur chaque champ, pas ici --}}

        @required($required)
        {{ $attributes->merge(['class' =>
            'w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-sm text-black ' .
            'placeholder:text-gray-500 hover:border-green-600 focus:border-green-700 my-transition'
        ]) }}
    />

    @error($name)
        <p id="{{ $name }}-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
