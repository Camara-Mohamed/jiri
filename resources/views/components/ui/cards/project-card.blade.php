@props([
    'title',
    'description' => null,
    'href' => '#',
])

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'flex w-full max-w-80 flex-col overflow-hidden rounded-2xl bg-c-white',
        'my-box-shadow my-transition',
    ]) }}
>
    <div class="flex flex-col gap-4 border-b border-bg-light p-6">
        <x-ui.titles.h3>{{ $title }}</x-ui.titles.h3>

        @if ($description)
            <x-ui.contents.p>{{ $description }}</x-ui.contents.p>
        @endif
    </div>

    <div
        class="flex items-center justify-between gap-2.5 px-6 py-4 font-primary text-sm text-text-light group-hover:bg-c-green group-hover:text-c-white">
        <span>En savoir plus</span>

        <svg aria-hidden="true" class="size-3.5 -rotate-90" viewBox="0 0 14 14" fill="none">
            <path d="M3 5l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                  stroke-linejoin="round"/>
        </svg>
    </div>
</a>
