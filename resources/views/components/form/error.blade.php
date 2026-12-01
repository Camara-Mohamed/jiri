@props(['name'])

@error($name)
    <span id="{{ $name }}-error" role="alert" class="text-sm text-red-600">{{ $message }}</span>
@enderror
