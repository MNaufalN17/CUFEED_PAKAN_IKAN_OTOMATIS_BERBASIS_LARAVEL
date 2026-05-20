<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\FeedingSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedingScheduleController extends Controller
{
    public function index()
    {
        $schedules = FeedingSchedule::with(['device', 'times', 'days'])
            ->latest()
            ->get();

        $devices = Device::where('is_active', true)
            ->latest()
            ->get();

        return view('schedules.index', compact('schedules', 'devices'));
    }

    public function create()
    {
        $devices = Device::where('is_active', true)->latest()->get();

        return view('schedules.create', compact('devices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_id' => ['required', 'exists:devices,id'],
            'name' => ['required', 'string', 'max:255'],
            'schedule_type' => ['required', 'in:one_time,daily,weekly'],
            'repeat_mode' => ['required', 'in:once,until_date,forever'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'timezone' => ['required', 'string'],
            'times_text' => ['required', 'string'],
            'weekdays' => ['nullable', 'array'],
            'weekdays.*' => ['integer', 'in:1,2,3,4,5,6,7'],
        ]);

        $times = collect(preg_split('/\r\n|\r|\n/', $validated['times_text']))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique()
            ->values();

        if ($times->isEmpty()) {
            return back()->withErrors([
                'times_text' => 'Minimal satu jam pakan harus diisi.',
            ])->withInput();
        }

        foreach ($times as $time) {
            if (! preg_match('/^\d{2}:\d{2}$/', $time)) {
                return back()->withErrors([
                    'times_text' => 'Format jam harus HH:MM, contoh 08:00',
                ])->withInput();
            }
        }

        if ($validated['schedule_type'] === 'weekly' && empty($validated['weekdays'])) {
            return back()->withErrors([
                'weekdays' => 'Untuk jadwal mingguan, pilih minimal satu hari.',
            ])->withInput();
        }

        if ($validated['schedule_type'] === 'one_time') {
            $validated['repeat_mode'] = 'once';
        }

        if ($validated['repeat_mode'] !== 'until_date') {
            $validated['end_date'] = null;
        }

        DB::transaction(function () use ($validated, $times) {
            $schedule = FeedingSchedule::create([
                'device_id' => $validated['device_id'],
                'name' => $validated['name'],
                'schedule_type' => $validated['schedule_type'],
                'repeat_mode' => $validated['repeat_mode'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'] ?? null,
                'timezone' => $validated['timezone'],
                'is_active' => true,
            ]);

            foreach ($times as $time) {
                $schedule->times()->create([
                    'feed_time' => $time . ':00',
                ]);
            }

            if (! empty($validated['weekdays'])) {
                foreach ($validated['weekdays'] as $day) {
                    $schedule->days()->create([
                        'weekday' => $day,
                    ]);
                }
            }
        });

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal pakan berhasil ditambahkan.');
    }
}