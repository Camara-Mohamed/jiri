<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('pages::evaluator-student')
        ->assertStatus(200);
});
