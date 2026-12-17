<div>
    <div x-show="$wire.open"
         x-cloak
         class="fixed inset-0 z-40 bg-black/30"
         @click="$wire.close()"></div>

    <aside x-show="$wire.open"
           x-cloak
           x-transition
           @click.outside="$wire.close()"
           @keyup.escape.window="$wire.close()"
           style="max-width: {{ $width }}"
           class="fixed inset-y-0 right-0 z-50 flex w-full flex-col rounded-l-2xl bg-c-white
            my-box-shadow">
        <header class="flex items-center justify-between border-b border-bg-light p-6">
            <h2 class="font-secondary text-2xl text-text-normal">{{ $title }}</h2>
            <button @click="$wire.close()"
                    class="cursor-pointer hover:underline">
                Fermer
            </button>
        </header>

        @if ($form)
            <livewire:dynamic-component :is="$form"
                                        :id="$id"
                                        :key="$form.'-'.$id"/>
        @endif
    </aside>
</div>
