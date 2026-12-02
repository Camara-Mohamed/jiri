<?php

use App\Models\Contact;
use App\Models\Jiri;
use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dashboard')]
class extends Component
{
    /**
     * @return Collection<int, Jiri>
     */
    #[Computed]
    public function jiris(): Collection
    {
        return auth()->user()->jiris()->latest('date')->take(3)->get();
    }

    /**
     * @return Collection<int, Project>
     */
    #[Computed]
    public function projects(): Collection
    {
        return auth()->user()->projects()->latest()->take(3)->get();
    }

    /**
     * @return Collection<int, Contact>
     */
    #[Computed]
    public function contacts(): Collection
    {
        return auth()->user()->contacts()->orderBy('last_name')->get();
    }
};
