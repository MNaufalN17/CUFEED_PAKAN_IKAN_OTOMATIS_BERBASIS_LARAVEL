<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\FeedCommand;
use Illuminate\Http\Request;

class FeedCommandController extends Controller
{
    public function index(Request $request)
    {
        $query = FeedCommand::with(['device', 'schedule'])->latest();

        if ($request->filled('device_id')) {
            $query->where('device_id', $request->device_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        $commands = $query->paginate(15)->withQueryString();
        $devices = Device::orderBy('name')->get();

        return view('feed-commands.index', compact('commands', 'devices'));
    }

    public function storeManual(Request $request)
    {
        $validated = $request->validate([
            'device_id' => ['required', 'exists:devices,id'],
        ]);

        FeedCommand::create([
            'device_id' => $validated['device_id'],
            'feeding_schedule_id' => null,
            'command_type' => 'feed_now',
            'source' => 'dashboard',
            'scheduled_for' => now(),
            'status' => 'pending',
            'executed_at' => null,
            'notes' => 'Feed Now dari dashboard',
        ]);

        return back()->with('success', 'Command Feed Now berhasil dibuat.');
    }
}