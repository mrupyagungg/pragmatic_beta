<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GameController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Dashboard (hanya bisa diakses jika login dan email terverifikasi)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profil (edit, update, hapus)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Game (tampilan game)
Route::middleware('auth')->group(function () {  
    Route::get('/game', [GameController::class, 'index'])->middleware(['auth'])->name('game');
    Route::get('/game/spin', [GameController::class, 'spin'])->middleware(['auth'])->name('spin.ajax');
    Route::post('/game/spin', [GameController::class, 'spin'])->name('game.spin');

});

require __DIR__.'/auth.php';