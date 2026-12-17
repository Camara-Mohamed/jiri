<div x-data="{ open: false }" class="relative" @click.outside="open = false" @keyup.escape.window="open = false">
    <button type="button"
            @click="open = ! open"
            class="my-transition rounded-2xl px-3 py-1 font-primary text-sm text-text-light hover:bg-bg-light">
        <x-icons.ellipsis-vertical class="size-5" />
    </button>

    <div x-show="open"
         x-cloak
         x-transition
         class="absolute right-0 z-10 mt-2 flex w-44 flex-col gap-1 rounded-2xl bg-c-white p-2 my-box-shadow">
        @foreach ($items as $item)
            @if (isset($item['href']))
                <a href="{{ $item['href'] }}"
                   class="rounded-xl px-4 py-2 font-primary text-sm text-text-normal hover:bg-c-green-hover">
                    {{ $item['label'] }}
                </a>
            @else
                <button type="button"
                        @click="open = false; $dispatch('{{ $item['event'] }}', @js($item['payload'] ?? []))"
                        class="rounded-xl px-4 py-2 text-left font-primary text-sm text-text-normal hover:bg-c-green-hover">
                    {{ $item['label'] }}
                </button>
            @endif
        @endforeach
    </div>
</div>
