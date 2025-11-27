<?php

use App\Http\Controllers\BannedPokemonsController;
use App\Http\Controllers\CustomPokemonController;
use App\Http\Controllers\InfoController;
use App\Http\Middleware\EnsureSecretKeyIsValid;
use Illuminate\Support\Facades\Route;


Route::middleware(EnsureSecretKeyIsValid::class)->group(function() {
    Route::get('/banned', [BannedPokemonsController::class, 'index']);
    Route::post('/banned', [BannedPokemonsController::class, 'store']);
    Route::delete('/banned/{name}', [BannedPokemonsController::class, 'destroy']);

    Route::get('/custom-pokemons', [CustomPokemonController::class, 'index']);
    Route::post('/custom-pokemons', [CustomPokemonController::class, 'store']);
    Route::put('/custom-pokemons/{id}', [CustomPokemonController::class, 'update']);
    Route::delete('/custom-pokemons/{id}', [CustomPokemonController::class, 'destroy']);
});

Route::post('/info', InfoController::class);
