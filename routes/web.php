<?php

use App\Http\Controllers\SecretController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::post('/secret', [SecretController::class, 'store']);
Route::get('/s/{token}', [SecretController::class, 'show']);
Route::post('/s/{token}', [SecretController::class, 'unlock']);
Route::get('/secret/result/{token}', [SecretController::class, 'result']);