<?php


use App\Http\Controllers\Api\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Http\Request;

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// Una API Key no tiene un token que se pueda cerrar.
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth:sanctum');

// El mismo parámetro {user} admite el ID o el correo en show, update y destroy.
Route::bind('user', function ($value) {
    return ctype_digit($value)
        ? User::findOrFail($value)
        : User::where('email', $value)->firstOrFail();
});


Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();  // CORRECCIÓ: dejas 'index' dentro del middleware y luego fuera 
});


Route::apiResource('user', UserController::class)->only(['index', 'show', 'update', 'destroy']);  // CORRECCIO: afegit 'show'
