<?php

use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component
{
    public bool $open = false;

    public string $title = '';

    public string $text = '';

    public string $action = 'Confirmer';

    public string $event = '';

    public string $id = '';

    #[On('open-modal')]
    public function openModal(string $title = '', string $text = '', string $action = 'Confirmer', string $event = '',
        string $id = ''): void
    {
        $this->title = $title;
        $this->text = $text;
        $this->action = $action;
        $this->event = $event;
        $this->id = $id;
        $this->open = true;
    }

    public function confirm(): void
    {
        if ($this->event !== '') {
            $this->dispatch($this->event, id: $this->id);
        }

        $this->close();
    }

    #[On('close-modal')]
    public function close(): void
    {
        $this->open = false;
        $this->title = '';
        $this->text = '';
        $this->event = '';
        $this->id = '';
    }
};
