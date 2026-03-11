<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/chart', [DashboardController::class, 'chartData']);
Route::get('/map',   [DashboardController::class, 'mapData']);
