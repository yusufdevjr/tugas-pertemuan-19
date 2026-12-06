<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuditKeamananPerpusController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('perpus-keamanan')->group(function () {
    Route::get('/', [AuditKeamananPerpusController::class, 'index']);
    Route::post('/ulasan', [AuditKeamananPerpusController::class, 'simpanUlasan']);
});