<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('/dashboard', 'pages::dashboard')
        ->name('dashboard');

    Route::livewire('/jiris', 'pages::jiri')
        ->name('jiri');
    Route::livewire('/jiris/{jiri}', 'pages::jiri-show')
        ->name('jiri.show');
    Route::livewire('/jiris/{jiri}/students/{student}', 'pages::jiri-student')
        ->name('jiri.student');

    Route::livewire('/projects', 'pages::project')
        ->name('project');
    Route::livewire('/projects/{project}', 'pages::project-show')
        ->name('project.show');

    Route::livewire('/contacts', 'pages::contact')
        ->name('contact');
    Route::livewire('/contacts/{contact}', 'pages::contact-show')
        ->name('contact.show');

    Route::livewire('/profil', 'pages::profil')
        ->name('profil');
});
