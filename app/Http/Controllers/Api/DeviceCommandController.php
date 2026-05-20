<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\FeedCommand;
use Illuminate\Http\Request;

class DeviceCommandController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'device_code' => ['required', 'string'],
            'api_token'   => ['required', 'string'],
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

        $command = FeedCommand::where('device_id', $device->id)
            ->whereIn('status', ['pending', 'sent'])
            ->orderBy('scheduled_for')
            ->orderBy('id')
            ->first();

        if (! $command) {
            return response()->json([
                'message' => 'Tidak ada command',
                'data' => null,
            ]);
        }

        if ($command->status === 'pending') {
            $command->update([
                'status' => 'sent',
            ]);
            $command->refresh();
        }

        return response()->json([
            'message' => 'Command tersedia',
            'data' => [
                'id' => $command->id,
                'command_type' => $command->command_type,
                'source' => $command->source,
                'scheduled_for' => $command->scheduled_for,
                'feeding_schedule_id' => $command->feeding_schedule_id,
                'notes' => $command->notes,
                'status' => $command->status,
            ],
        ]);
    }
}