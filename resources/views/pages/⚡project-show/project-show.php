<?php

use App\Models\Project;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Projet')]
class extends Component
{
    public function mount(Project $project): void
    {
        $this->authorize('view', $project);
    }
};
