<?php

use App\Http\Controllers\ArtistController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\WaveController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/home', [HomeController::class, 'index']);
Route::get('/songs', [SongController::class, 'index']);
Route::get('/songs/featured', [SongController::class, 'featured']);
Route::get('/songs/search', [SongController::class, 'search']);
Route::get('/songs/{song}', [SongController::class, 'show']);
Route::post('/songs/{song}/play', [SongController::class, 'play']);

Route::get('/playlists/featured', [PlaylistController::class, 'featured']);
Route::get('/playlists/{playlist}', [PlaylistController::class, 'show']);

Route::get('/artists', [ArtistController::class, 'index']);
Route::get('/artists/{artist}', [ArtistController::class, 'show']);
Route::post('/artists', [ArtistController::class, 'store']);

Route::get('/genres', [GenreController::class, 'index']);

// External API import
Route::get('/import/itunes', [ImportController::class, 'searchItunes']);
Route::get('/import/jamendo', [ImportController::class, 'searchJamendo']);
Route::post('/import', [ImportController::class, 'import']);

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/songs', [SongController::class, 'store']);

    Route::get('/playlists', [PlaylistController::class, 'index']);
    Route::post('/playlists', [PlaylistController::class, 'store']);
    Route::put('/playlists/{playlist}', [PlaylistController::class, 'update']);
    Route::delete('/playlists/{playlist}', [PlaylistController::class, 'destroy']);
    Route::post('/playlists/{playlist}/songs', [PlaylistController::class, 'addSong']);
    Route::delete('/playlists/{playlist}/songs/{songId}', [PlaylistController::class, 'removeSong']);

    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites/{song}', [FavoriteController::class, 'toggle']);
    Route::get('/favorites/{song}/check', [FavoriteController::class, 'check']);

    Route::get('/wave', [WaveController::class, 'get']);
    Route::post('/wave/play', [WaveController::class, 'recordPlay']);
    Route::post('/wave/refresh', [WaveController::class, 'refresh']);
});
