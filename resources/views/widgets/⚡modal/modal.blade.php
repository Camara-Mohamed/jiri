<div>
    <div x-show="$wire.open"
         x-cloak
         class="fixed inset-0 z-40 bg-black/30"
         @click="$wire.close()"></div>

    <div x-show="$wire.open"
         x-cloak
         x-transition
         class="fixed inset-y-0 right-0 left-72 z-50 flex items-center justify-center p-4 pointer-events-none">
        <div class="flex w-96 flex-col gap-8 rounded-2xl bg-c-white p-6 my-box-shadow">
            <div class="flex flex-col gap-2">
                <h2 class="font-secondary text-2xl text-text-normal">{{ $title }}</h2>

                @if ($text)
                    <p class="font-primary text-sm text-text-light">{{ $text }}</p>
                @endif
            </div>

            <footer class="flex justify-end gap-3">
                <x-form.button variant="secondary" wire:click="close">
                    Annuler
                </x-form.button>

                <x-form.button wire:click="confirm">
                    {{ $action }}
                </x-form.button>
            </footer>
        </div>
    </div>
</div>
