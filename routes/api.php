<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KolamController;

Route::controller(KolamController::class)->group(function () {
    Route::get('/kolam', 'index');
    Route::post('/kolam', 'store');
    Route::get('/kolam/create', 'create');
    Route::get('/kolam/{id}/edit', 'edit');
    Route::put('/kolam/{id}', 'update');
    Route::patch('/kolam/{id}', 'update');
    Route::delete('/kolam/{id}', 'destroy');
});
