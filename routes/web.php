<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('dashboard', function () {
    return view('dashboard', [
        'players' => User::whereDoesntHave('roles', function ($query) {
            $query->where('name', 'support_agent');
        })->withCount('playerNotes')->orderBy('name')->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('players/{player}/notes', function (User $player) {
    return view('players.notes', ['player' => $player]);
})->middleware(['auth'])->name('players.notes');

require __DIR__.'/auth.php';
