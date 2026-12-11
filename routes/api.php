<?php

use App\Http\Controllers\Api\PlaylistController;
use App\Http\Middleware\EnsureValidApiKey;
use Illuminate\Support\Facades\Route;

// TD clé API : toutes les routes de ce groupe exigent un header "x-api-key" valide.
Route::middleware(EnsureValidApiKey::class)->group(function () {
    Route::get('/playlists', [PlaylistController::class, 'index'])->name('api.playlists.index');
});
