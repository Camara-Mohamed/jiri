<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('pages::jiri')
        ->assertStatus(200);
});
