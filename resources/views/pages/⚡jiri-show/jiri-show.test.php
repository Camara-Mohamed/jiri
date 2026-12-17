<?php

use App\Models\Jiri;
use App\Models\User;
use Livewire\Livewire;

it('renders successfully', function () {
    $user = User::factory()->create();
    $jiri = Jiri::factory()->create(['user_id' => $user->id]);

    Livewire::actingAs($user)
        ->test('pages::jiri-show', ['jiri' => $jiri])
        ->assertStatus(200);
});
