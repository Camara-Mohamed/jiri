@props([
    'id',
    'title',
    'status',
    'date' => null,
    'description' => null,
    'href' => '#',
])

<div {{ $attributes->class([
    'flex w-full max-w-80 flex-col rounded-2xl bg-c-white my-box-shadow',
]) }}>
    <div class="flex flex-1 flex-col gap-6 border-b border-bg-light p-6">
        <div class="flex flex-col gap-2">
            <div class="flex items-start justify-between gap-4">
                <x-ui.tag>
                    {{ $status }}
                </x-ui.tag>
            </div>

            <h3 class="font-secondary text-base text-text-normal">{{ $title }}</h3>
        </div>

        <div class="flex flex-col gap-4">
            <div class="flex flex-col gap-1">
                @if ($date)
                    <p class="font-primary text-xs text-text-light">{{ $date }}</p>
                @endif

                @if ($description)
                    <p class="font-primary text-sm text-text-light">{{ $description }}</p>
                @endif
            </div>
        </div>
    </div>

    <a href="{{ $href }}"
       class="my-transition flex items-center justify-between rounded-b-2xl px-6 py-4 font-primary text-sm text-text-light hover:bg-c-green-hover hover:text-text-normal">
        <span class="underline">En savoir plus</span>
        <x-icons.arrow-right class="size-4" />
    </a>
</div>
