<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\ChaosController;
use App\Http\Controllers\TestController;

Route::post('/process-transaction', [TransactionController::class, 'process']);
Route::get('/health', [HealthController::class, 'check']);

// Chaos
Route::post('/chaos/toggle', [ChaosController::class, 'toggle']);
Route::get('/chaos/status', [ChaosController::class, 'status']);

// Individual Service Tests
Route::post('/test/fraud', [TestController::class, 'testFraud']);
Route::post('/test/decision', [TestController::class, 'testDecision']);
Route::get('/test/logs', [TestController::class, 'getLogs']);
Route::post('/test/notification', [TestController::class, 'testNotification']);
