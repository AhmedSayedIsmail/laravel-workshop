<?php

use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\TripController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/maintenance/request', [MaintenanceController::class, 'storeMintaine']);
Route::post('/trips/calculate', [TripController::class, 'calculateTrip']);
