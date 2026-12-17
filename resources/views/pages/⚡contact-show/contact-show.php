<?php

use App\Models\Contact;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Contact')]
class extends Component
{
    public function mount(Contact $contact): void
    {
        $this->authorize('view', $contact);
    }
};
