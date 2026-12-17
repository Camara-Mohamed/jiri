@props([
    'title',
    'description' => null,
    'href' => '#',
])

<div {{ $attributes->class([
    'flex w-full max-w-80 flex-col rounded-2xl bg-c-white my-box-shadow my-transition',
]) }}>
    <div class="flex flex-1 flex-col gap-4 border-b border-bg-light p-6">
        <x-ui.titles.h3>{{ $title }}</x-ui.titles.h3>

        @if ($description)
            <x-ui.contents.p>{{ $description }}</x-ui.contents.p>
        @endif
    </div>

    <a href="{{ $href }}"
       class="my-transition flex items-center justify-between gap-2.5 rounded-b-2xl px-6 py-4 font-primary text-sm text-text-light hover:bg-c-green-hover hover:text-text-normal">
        <span class="underline">En savoir plus</span>
        <x-icons.arrow-right class="size-4" />
    </a>
</div>
