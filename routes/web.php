<?php

use App\Models\Kos;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KosController;

Route::get('/', function () {
    return view('index');
});
Route::get('/', [KosController::class, 'index']);
Route::resource('kos', KosController::class);


