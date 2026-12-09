<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('task.list')
        ->assertStatus(200);
});
