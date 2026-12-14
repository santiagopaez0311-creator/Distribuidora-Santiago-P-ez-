<?php

use App\Http\Controllers\ClimaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/clima', [ClimaController::class, 'index'])->name('clima.index');