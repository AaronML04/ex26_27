<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::bind('user', function ($value) {
    return ctype_digit($value)
        ? User::findOrFail($value)
        : User::where('email', $value)->firstOrFail();
});


Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});
