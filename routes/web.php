<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controllernya;

Route::controller(Controllernya::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/create', 'create');
    Route::get('/edit/{id}', 'edit');
    Route::post('/backlogs', 'store');
    Route::put('/backlogs/{id}', 'update');
    Route::delete('/backlogs/{id}', 'destroy');
});