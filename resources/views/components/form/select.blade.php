@props([
    'label'       => null,
    'name'        => null,
    'options'     => [],
    'placeholder' => null,
    'required'    => false,
])

<div class="flex flex-col gap-2">
    @if($label)
        <label for="{{ $name }}" class="text-sm font-semibold text-black">
            {{ $label }}@if($required)
                <abbr title="Requis" class="text-red-600 no-underline"> *</abbr>
            @endif
        </label>
    @endif

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        @required($required)
        {{ $attributes->merge(['class' =>
            'w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-sm text-black ' .
            'hover:border-green-600 focus:border-green-700 transition-colors duration-200'
        ]) }}
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach($options as $option)
            @if(is_array($option))
                <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
            @else
                <option value="{{ $option->value }}">{{ $option->label() }}</option>
            @endif
        @endforeach
    </select>

    @error($name)
    <p id="{{ $name }}-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
