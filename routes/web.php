<?php
use App\Http\Controllers\BukuTamuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('api')->group(function () {
    Route::apiResource('bukutamu', BukuTamuController::class);
});