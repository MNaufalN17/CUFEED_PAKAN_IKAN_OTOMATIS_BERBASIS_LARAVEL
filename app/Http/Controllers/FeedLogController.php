<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\FeedLog;
use Illuminate\Http\Request;

class FeedLogController extends Controller
{
    public function index(Request $request)
    {
        $query = FeedLog::with(['device', 'schedule', 'command'])->latest('executed_at');

        if ($request->filled('device_id')) {
            $query->where('device_id', $request->device_id);
        }

        if ($request->filled('result')) {
            $query->where('result', $request->result);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        $logs = $query->paginate(15)->withQueryString();
        $devices = Device::orderBy('name')->get();

        return view('feed-logs.index', compact('logs', 'devices'));
    }
}