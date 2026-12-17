<?php

use App\Models\Jiri;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Jiri')]
class extends Component
{
    public function mount(Jiri $jiri): void
    {
        $this->authorize('view', $jiri);
    }
};
