<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('pages::evaluator-jiri')
        ->assertStatus(200);
});
