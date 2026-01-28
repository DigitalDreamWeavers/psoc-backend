<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehicleLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\VoiceController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/sms/send-one', [SmsController::class, 'sendOne']);
Route::get('/sms/balance', [SmsController::class, 'getBalance']);
Route::post('/voice/call', [VoiceController::class, 'makeCall']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/vehicle-detect', [VehicleLogController::class, 'store']);
    Route::get('/vehicle-logs', [VehicleLogController::class, 'index']);
});

