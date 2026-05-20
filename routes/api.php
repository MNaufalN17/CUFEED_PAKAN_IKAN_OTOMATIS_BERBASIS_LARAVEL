<?php

use App\Http\Controllers\Api\DeviceCommandController;
use App\Http\Controllers\Api\DeviceFeedResultController;
use App\Http\Controllers\Api\DeviceTelemetryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/ping', function () {
    return response()->json([
        'message' => 'Laravel API aktif',
        'status' => 'ok',
    ]);
});

Route::post('/device/telemetry', [DeviceTelemetryController::class, 'store']);

Route::get('/device/commands', [DeviceCommandController::class, 'index']);
Route::post('/device/feed-result', [DeviceFeedResultController::class, 'store']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
