<?php

use Illuminate\Support\Facades\Route;

Route::prefix('evaluator/{token}')->group(function () {
    Route::livewire('/', 'pages::evaluator')
        ->name('evaluator.dashboard');
    Route::livewire('/jiris/{jiri}', 'pages::evaluator-jiri')
        ->name('evaluator.jiri');
    Route::livewire('/jiris/{jiri}/students/{student}', 'pages::evaluator-student')
        ->name('evaluator.student');
});
