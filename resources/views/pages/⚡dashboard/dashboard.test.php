<?php

use App\Models\User;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;

it('renders successfully', function () {
    actingAs(User::factory()->create());

    Livewire::test('pages::dashboard')
        ->assertStatus(200);
});
