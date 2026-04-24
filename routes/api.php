<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TournamentController;

// Этот маршрут будет доступен по адресу http://ra2-cyber-tournaments-php.test/api/tournaments
Route::get('/tournaments', [TournamentController::class, 'index']);

Route::post('/tournaments/create-tournament', [TournamentController::class, 'store']);

Route::get('/tournaments/{id}', [TournamentController::class, 'show']);

Route::match(['put', 'patch'], '/tournaments/{id}', [TournamentController::class, 'update']);

Route::delete('/tournaments/{id}', [TournamentController::class, 'destroy']);