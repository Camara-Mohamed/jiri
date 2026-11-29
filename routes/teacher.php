<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('/dashboard', 'pages::dashboard')->name('dashboard');
    Route::livewire('/jiris', 'pages::jiri')->name('jiri');
    Route::livewire('/contacts', 'pages::contact')->name('contact');
    Route::livewire('/projects', 'pages::project')->name('project');
    Route::livewire('/profil', 'pages::profil')->name('profil');
});
