<?php

use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component
{
    public bool $open = false;

    public string $form = '';

    public string $id = '';

    public string $title = '';

    public string $width = '40%';

    #[On('open-drawer')]
    public function openDrawer(string $form = '', string $id = '', string $title = '', string $width = '40%'): void
    {
        $this->form = $form;
        $this->id = $id;
        $this->title = $title;
        $this->width = $width;
        $this->open = true;
    }

    #[On('close-drawer')]
    public function close(): void
    {
        $this->open = false;
        $this->form = '';
        $this->id = '';
        $this->title = '';
    }
};
