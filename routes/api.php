<?php

use Illuminate\Http\Request;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiInstrukturController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('login', [ApiAuthController::class, 'login']);
Route::post('register', [ApiAuthController::class, 'register']);
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('logout', [ApiAuthController::class, 'logout']);
    Route::get('student', [ApiInstrukturController::class, 'index']);
    Route::post('student ', [ApiInstrukturController::class, 'store']);
    Route::get('student/{id}', [ApiInstrukturController::class, 'show']);
    Route::put('student/{id}', [ApiInstrukturController::class, 'update']);
    Route::delete('student/{id}', [ApiInstrukturController::class, 'destroy']);
    Route::apiResource('student', ApiAuthController::class);
});
