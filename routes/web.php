<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WatchlistController;

Route::get('/', function () {
    return redirect('/watchlist');
});

Route::get('/watchlist', [WatchlistController::class, 'index']);

Route::get('/watchlist/tambah', [WatchlistController::class, 'create']);
Route::post('/watchlist/tambah', [WatchlistController::class, 'store']);

Route::get('/watchlist/edit/{id}', [WatchlistController::class,'edit']);
Route::post('/watchlist/update/{id}', [WatchlistController::class, 'update']);

Route::get('/watchlist/hapus/{id}', [WatchlistController::class, 'destroy']);
