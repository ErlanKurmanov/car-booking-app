<?php
use App\Http\Controllers\CarController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/cars/available', [CarController::class, 'index']);
});

Route::get('/greeting', function () {
    return 'Hello World';
});
