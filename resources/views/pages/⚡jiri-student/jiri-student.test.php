<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('pages::jiri-student')
        ->assertStatus(200);
});
