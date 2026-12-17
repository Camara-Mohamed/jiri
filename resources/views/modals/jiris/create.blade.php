<?php

use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate('required|string|min:3|max:255')]
    public string $title = '';

    #[Validate('required|string')]
    public string $description = '';

    #[Validate('required|date')]
    public string $date = '';

    #[Validate('required|date_format:H:i')]
    public string $start_time = '';

    #[Validate('required|date_format:H:i|after:start_time')]
    public string $end_time = '';

    #[Validate('required|string|max:255')]
    public string $local = '';

    public function save(): void
    {
        $this->validate();

        auth()->user()->jiris()->create([
            'title' => $this->title,
            'description' => $this->description,
            'date' => $this->date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'local' => $this->local,
        ]);

        $this->dispatch('jiri-saved');
        $this->dispatch('close-drawer');
    }
};
?>

<div class="flex h-full flex-col">
    <form wire:submit="save" class="flex flex-1 flex-col">
        <div class="flex flex-1 flex-col gap-6 overflow-y-auto p-6">
            <x-form.input name="title" label="Nom" wire:model="title" required />

            <x-form.textarea name="description" label="Description" wire:model="description" required />

            <x-form.input name="date" label="Date" type="date" wire:model="date" required />

            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="start_time" label="Heure de début" type="time" wire:model="start_time" required />
                <x-form.input name="end_time" label="Heure de fin" type="time" wire:model="end_time" required />
            </div>

            <x-form.input name="local" label="Local" wire:model="local" required />
        </div>

        <footer class="flex justify-end gap-3 border-t border-bg-light p-6">
            <x-form.button variant="secondary" @click="$dispatch('close-drawer')">
                Annuler
            </x-form.button>

            <x-form.button type="submit">
                Créer le jiri
            </x-form.button>
        </footer>
    </form>
</div>
