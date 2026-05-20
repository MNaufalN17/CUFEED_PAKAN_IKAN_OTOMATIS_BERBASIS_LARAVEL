<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Telemetry;
use Illuminate\Http\Request;

class DeviceTelemetryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_code'   => ['required', 'string'],
            'api_token'     => ['required', 'string'],
            'water_value'   => ['required', 'integer'],
            'water_status'  => ['required', 'string'],
            'servo_status'  => ['required', 'string'],
            'system_status' => ['required', 'string'],
        ]);

        $device = Device::where('device_code', $validated['device_code'])
            ->where('api_token', $validated['api_token'])
            ->first();

        if (! $device) {
            return response()->json([
                'message' => 'Device tidak valid'
            ], 401);
        }

        $telemetry = Telemetry::create([
            'device_id'     => $device->id,
            'water_value'   => $validated['water_value'],
            'water_status'  => $validated['water_status'],
            'servo_status'  => $validated['servo_status'],
            'system_status' => $validated['system_status'],
            'sent_at'       => now(),
        ]);

        $device->update([
            'last_seen_at' => now(),
        ]);

        return response()->json([
            'message' => 'Telemetry berhasil disimpan',
            'data' => $telemetry,
        ], 201);
    }
}