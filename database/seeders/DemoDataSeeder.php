<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Device;
use App\Models\Telemetry;
use App\Models\FeedingSchedule;
use App\Models\FeedCommand;
use App\Models\FeedLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // =========================
        // USER ADMIN
        // =========================
        $admin = User::create([
            'name' => 'Admin IoT',
            'email' => 'admin@iot.local',
            'password' => Hash::make('12345678'),
        ]);

        // =========================
        // DEVICES
        // =========================
        $device1 = Device::create([
            'name' => 'ESP32 Kolam 1',
            'device_code' => 'KOLAM-01',
            'api_token' => 'token-kolam-01',
            'location' => 'Kolam Depan',
            'is_active' => true,
            'last_seen_at' => now()->subMinutes(2),
        ]);

        $device2 = Device::create([
            'name' => 'ESP32 Kolam 2',
            'device_code' => 'KOLAM-02',
            'api_token' => 'token-kolam-02',
            'location' => 'Kolam Belakang',
            'is_active' => true,
            'last_seen_at' => now()->subMinutes(10),
        ]);

        $device3 = Device::create([
            'name' => 'ESP32 Kolam 3',
            'device_code' => 'KOLAM-03',
            'api_token' => 'token-kolam-03',
            'location' => 'Kolam Cadangan',
            'is_active' => false,
            'last_seen_at' => null,
        ]);

        // =========================
        // TELEMETRY
        // =========================
        $telemetryRows = [
            [
                'device_id' => $device1->id,
                'water_value' => 950,
                'water_status' => 'RENDAH',
                'servo_status' => 'TUTUP',
                'system_status' => 'ONLINE',
                'sent_at' => now()->subMinutes(30),
            ],
            [
                'device_id' => $device1->id,
                'water_value' => 1450,
                'water_status' => 'NORMAL',
                'servo_status' => 'TUTUP',
                'system_status' => 'ONLINE',
                'sent_at' => now()->subMinutes(20),
            ],
            [
                'device_id' => $device1->id,
                'water_value' => 1780,
                'water_status' => 'NORMAL',
                'servo_status' => 'BUKA',
                'system_status' => 'ONLINE',
                'sent_at' => now()->subMinutes(5),
            ],
            [
                'device_id' => $device2->id,
                'water_value' => 2100,
                'water_status' => 'TINGGI',
                'servo_status' => 'TUTUP',
                'system_status' => 'ONLINE',
                'sent_at' => now()->subMinutes(40),
            ],
            [
                'device_id' => $device2->id,
                'water_value' => 1650,
                'water_status' => 'NORMAL',
                'servo_status' => 'TUTUP',
                'system_status' => 'ONLINE',
                'sent_at' => now()->subMinutes(12),
            ],
        ];

        foreach ($telemetryRows as $row) {
            Telemetry::create($row);
        }

        // =========================
        // FEEDING SCHEDULES
        // =========================

        // Schedule 1: Harian, 2x sehari
        $schedule1 = FeedingSchedule::create([
            'device_id' => $device1->id,
            'name' => 'Pakan Harian Kolam 1',
            'schedule_type' => 'daily',
            'repeat_mode' => 'forever',
            'start_date' => now()->toDateString(),
            'end_date' => null,
            'timezone' => 'Asia/Jakarta',
            'is_active' => true,
        ]);

        $schedule1->times()->createMany([
            ['feed_time' => '08:00:00'],
            ['feed_time' => '17:00:00'],
        ]);

        // Schedule 2: Mingguan, Senin Rabu Jumat
        $schedule2 = FeedingSchedule::create([
            'device_id' => $device2->id,
            'name' => 'Pakan Mingguan Kolam 2',
            'schedule_type' => 'weekly',
            'repeat_mode' => 'forever',
            'start_date' => now()->toDateString(),
            'end_date' => null,
            'timezone' => 'Asia/Jakarta',
            'is_active' => true,
        ]);

        $schedule2->times()->createMany([
            ['feed_time' => '07:00:00'],
            ['feed_time' => '16:00:00'],
        ]);

        $schedule2->days()->createMany([
            ['weekday' => 1], // Senin
            ['weekday' => 3], // Rabu
            ['weekday' => 5], // Jumat
        ]);

        // Schedule 3: One time
        $schedule3 = FeedingSchedule::create([
            'device_id' => $device1->id,
            'name' => 'Pakan Khusus Besok',
            'schedule_type' => 'one_time',
            'repeat_mode' => 'once',
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => null,
            'timezone' => 'Asia/Jakarta',
            'is_active' => true,
        ]);

        $schedule3->times()->createMany([
            ['feed_time' => '12:00:00'],
        ]);

        // =========================
        // FEED COMMANDS
        // =========================
        $command1 = FeedCommand::create([
            'device_id' => $device1->id,
            'feeding_schedule_id' => $schedule1->id,
            'command_type' => 'feed_now',
            'source' => 'schedule',
            'scheduled_for' => now()->addMinutes(15),
            'status' => 'pending',
            'executed_at' => null,
            'notes' => 'Command terjadwal berikutnya',
        ]);

        $command2 = FeedCommand::create([
            'device_id' => $device2->id,
            'feeding_schedule_id' => $schedule2->id,
            'command_type' => 'feed_now',
            'source' => 'schedule',
            'scheduled_for' => now()->subMinutes(25),
            'status' => 'executed',
            'executed_at' => now()->subMinutes(24),
            'notes' => 'Berhasil dieksekusi otomatis',
        ]);

        $command3 = FeedCommand::create([
            'device_id' => $device1->id,
            'feeding_schedule_id' => null,
            'command_type' => 'feed_now',
            'source' => 'dashboard',
            'scheduled_for' => now()->subMinutes(5),
            'status' => 'failed',
            'executed_at' => now()->subMinutes(4),
            'notes' => 'Servo tidak merespons',
        ]);

        // =========================
        // FEED LOGS
        // =========================
        FeedLog::create([
            'device_id' => $device2->id,
            'feeding_schedule_id' => $schedule2->id,
            'feed_command_id' => $command2->id,
            'source' => 'schedule',
            'executed_at' => now()->subMinutes(24),
            'result' => 'success',
            'notes' => 'Pakan otomatis berhasil',
        ]);

        FeedLog::create([
            'device_id' => $device1->id,
            'feeding_schedule_id' => null,
            'feed_command_id' => null,
            'source' => 'button',
            'executed_at' => now()->subMinutes(50),
            'result' => 'success',
            'notes' => 'Pakan manual dari push button',
        ]);

        FeedLog::create([
            'device_id' => $device1->id,
            'feeding_schedule_id' => null,
            'feed_command_id' => $command3->id,
            'source' => 'dashboard',
            'executed_at' => now()->subMinutes(4),
            'result' => 'failed',
            'notes' => 'Gagal saat eksekusi dari dashboard',
        ]);
    }
}