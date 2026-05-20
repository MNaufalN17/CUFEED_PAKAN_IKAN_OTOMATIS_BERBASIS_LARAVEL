<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::latest()->get();

        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'device_code' => ['required', 'string', 'max:100', 'unique:devices,device_code'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        Device::create([
            'name' => $validated['name'],
            'device_code' => $validated['device_code'],
            'api_token' => Str::random(40),
            'location' => $validated['location'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('devices.index')
            ->with('success', 'Device berhasil ditambahkan');
    }
}