<?php

use App\Http\Controllers\FeedCommandController;
use App\Http\Controllers\FeedLogController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\FeedingScheduleController;
use App\Models\Device;
use App\Models\Telemetry;
use App\Models\FeedCommand;
use App\Models\FeedLog;
use App\Models\FeedingSchedule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $deviceCount = Device::count();
        $activeDeviceCount = Device::where('is_active', true)->count();
        $onlineDeviceCount = Device::whereNotNull('last_seen_at')
            ->where('last_seen_at', '>=', now()->subMinutes(2))
            ->count();

        $scheduleCount = FeedingSchedule::count();
        $pendingCommandCount = FeedCommand::where('status', 'pending')->count();
        $feedLogCount = FeedLog::count();

        $latestTelemetry = Telemetry::with('device')
            ->latest('sent_at')
            ->first();

        $latestCommands = FeedCommand::with(['device', 'schedule'])
            ->latest()
            ->take(5)
            ->get();

        $latestLogs = FeedLog::with(['device', 'schedule'])
            ->latest('executed_at')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'deviceCount',
            'activeDeviceCount',
            'onlineDeviceCount',
            'scheduleCount',
            'pendingCommandCount',
            'feedLogCount',
            'latestTelemetry',
            'latestCommands',
            'latestLogs'
        ));
    })->name('dashboard');

    Route::get('/profile', function () {
        return 'Halaman profile sementara';
    })->name('profile.edit');

    Route::get('/monitoring', function () {
        $deviceCount = Device::count();
        $telemetryCount = Telemetry::count();
        $latestTelemetry = Telemetry::with('device')->latest('sent_at')->first();
        $latestTelemetries = Telemetry::with('device')
            ->latest('sent_at')
            ->take(10)
            ->get();

        return view('monitoring', compact(
            'deviceCount',
            'telemetryCount',
            'latestTelemetry',
            'latestTelemetries'
        ));
    })->name('monitoring');

    Route::get('/devices', [DeviceController::class, 'index'])->name('devices.index');
    Route::get('/devices/create', [DeviceController::class, 'create'])->name('devices.create');
    Route::post('/devices', [DeviceController::class, 'store'])->name('devices.store');

    Route::get('/schedules', [FeedingScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/schedules/create', [FeedingScheduleController::class, 'create'])->name('schedules.create');
    Route::post('/schedules', [FeedingScheduleController::class, 'store'])->name('schedules.store');

    Route::get('/feed-commands', [FeedCommandController::class, 'index'])->name('feed-commands.index');
    Route::post('/feed-commands/manual', [FeedCommandController::class, 'storeManual'])->name('feed-commands.manual');
    Route::get('/feed-logs', [FeedLogController::class, 'index'])->name('feed-logs.index');
});