<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\FeedCommand;
use App\Models\FeedLog;
use Illuminate\Http\Request;

class DeviceFeedResultController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_code'     => ['required', 'string'],
            'api_token'       => ['required', 'string'],
            'feed_command_id' => ['required', 'integer'],
            'result'          => ['required', 'string'],
            'notes'           => ['nullable', 'string'],
        ]);

        $device = Device::where('device_code', $validated['device_code'])
            ->where('api_token', $validated['api_token'])
            ->first();

        if (! $device) {
            return response()->json([
                'message' => 'Device tidak valid',
                'data' => null,
            ], 401);
        }

        $command = FeedCommand::where('id', $validated['feed_command_id'])
            ->where('device_id', $device->id)
            ->first();

        if (! $command) {
            return response()->json([
                'message' => 'Command tidak ditemukan',
                'data' => null,
            ], 404);
        }

        $isSuccess = strtolower($validated['result']) === 'success';
        $finalStatus = $isSuccess ? 'executed' : 'failed';
        $finalNotes = $validated['notes'] ?? $command->notes;

        $command->update([
            'status' => $finalStatus,
            'executed_at' => now(),
            'notes' => $finalNotes,
        ]);

        FeedLog::create([
            'device_id' => $device->id,
            'feeding_schedule_id' => $command->feeding_schedule_id,
            'feed_command_id' => $command->id,
            'source' => $command->source,
            'executed_at' => now(),
            'result' => $isSuccess ? 'success' : 'failed',
            'notes' => $finalNotes,
        ]);

        return response()->json([
            'message' => 'Feed result diterima',
            'data' => [
                'id' => $command->id,
                'status' => $command->status,
            ],
        ], 201);
    }
}