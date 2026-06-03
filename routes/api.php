<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController; 
use App\Http\Controllers\ItemController;     
use Illuminate\Support\Facades\Route;

// Route Publik
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route Terproteksi Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // Diproteksi oleh Sanctum, tapi metodenya dipisah untuk kebutuhan Role di Soal 5
    Route::apiResource('categories', CategoryController::class)->except(['destroy']);
    Route::apiResource('items', ItemController::class)->except(['destroy']);
    Route::delete('categories/{id}', [CategoryController::class, 'destroy'])->middleware('role:admin');
    Route::delete('items/{id}', [ItemController::class, 'destroy'])->middleware('role:admin');
});