<?php

use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/book', [APIController::class, 'books']);
Route::post('/book', [APIController::class, 'store']);
Route::patch('/book/{id}', [APIController::class, 'update']);
Route::delete('/book/{id}', [APIController::class, 'destroy']);
