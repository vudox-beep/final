<?php

use App\Http\Controllers\EmergencyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/emergency', [EmergencyController::class, 'store']);
Route::post('/emergency/{emergency}/location', [EmergencyController::class, 'updateLocation']);
Route::post('/emergency/{emergency}/audio', [EmergencyController::class, 'uploadAudio']);
Route::post('/emergency/{emergency}/resolve', [EmergencyController::class, 'resolve']);
