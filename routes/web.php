<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TournamentController;
use Illuminate\Support\Facades\Route;

// Halaman utama: ke dashboard kalau sudah login, kalau belum ke login.
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Auth — hanya untuk tamu (guest).
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Semua fitur privat — wajib login (middleware auth).
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('teams', TeamController::class);
    Route::resource('players', PlayerController::class);
    Route::resource('tournaments', TournamentController::class);
    Route::resource('matches', MatchController::class);

    // Peserta turnamen (pivot tournament_team).
    Route::post('/tournaments/{tournament}/teams', [TournamentController::class, 'addTeam'])
        ->name('tournaments.teams.store');
    Route::delete('/tournaments/{tournament}/teams/{team}', [TournamentController::class, 'removeTeam'])
        ->name('tournaments.teams.destroy');
});
