<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
// Autenticación
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/auth-check', [AuthController::class, 'check']);

// Endpoints de Tutores
Route::get('/tutors', [TutorController::class, 'index']);
Route::post('/tutors', [TutorController::class, 'store']);
Route::get('/tutors/{id}', [TutorController::class, 'show']);

// Endpoints de Temas
Route::get('/themes', function() {
    return \App\Models\Tema::all();
});

// Endpoints del Carrito
Route::get('/cart', [CartController::class, 'getCart']);
Route::post('/cart/add', [CartController::class, 'addToCart']);
Route::delete('/cart/item/{id}', [CartController::class, 'removeItem']);
Route::post('/cart/coupon', [CartController::class, 'applyCoupon']);
Route::post('/cart/checkout', [CartController::class, 'checkout']);
