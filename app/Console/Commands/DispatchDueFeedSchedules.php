<?php

namespace App\Console\Commands;

use App\Models\FeedCommand;
use App\Models\FeedingSchedule;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DispatchDueFeedSchedules extends Command
{
    protected $signature = 'feed:dispatch-due-schedules';
    protected $description = 'Membuat feed_commands dari feeding_schedules yang jatuh tempo';

    public function handle(): int
    {
        $created = 0;

        $schedules = FeedingSchedule::with(['device', 'times', 'days'])
            ->where('is_active', true)
            ->get();

        foreach ($schedules as $schedule) {
            if (! $schedule->device || ! $schedule->device->is_active) {
                $this->info("Skip schedule {$schedule->id}: device tidak aktif / tidak ada");
                continue;
            }

            $timezone = $schedule->timezone ?: 'Asia/Jakarta';

            try {
                $now = Carbon::now($timezone);
            } catch (\Throwable $e) {
                $this->error("Skip schedule {$schedule->id}: timezone tidak valid ({$timezone})");
                continue;
            }

            $today = $now->toDateString();
            $startDate = Carbon::parse($schedule->start_date, $timezone)->toDateString();
            $endDate = $schedule->end_date
                ? Carbon::parse($schedule->end_date, $timezone)->toDateString()
                : null;

            $this->info("Cek schedule {$schedule->id} | now={$now->format('Y-m-d H:i:s')} | type={$schedule->schedule_type}");

            if ($schedule->repeat_mode === 'once' && $today !== $startDate) {
                $this->info("Skip {$schedule->id}: repeat once tapi tanggal tidak cocok");
                continue;
            }

            if ($schedule->repeat_mode === 'until_date') {
                if ($today < $startDate) {
                    $this->info("Skip {$schedule->id}: belum mulai");
                    continue;
                }

                if (! $endDate || $today > $endDate) {
                    $this->info("Skip {$schedule->id}: sudah lewat end_date");
                    continue;
                }
            }

            if ($schedule->repeat_mode === 'forever' && $today < $startDate) {
                $this->info("Skip {$schedule->id}: start_date belum mulai");
                continue;
            }

            if ($schedule->schedule_type === 'weekly') {
                $currentWeekday = $now->isoWeekday();

                if (! $schedule->days->contains('weekday', $currentWeekday)) {
                    $this->info("Skip {$schedule->id}: weekday tidak cocok");
                    continue;
                }
            }

            foreach ($schedule->times as $time) {
                $feedTime = Carbon::parse($time->feed_time)->format('H:i');

                $scheduledAt = Carbon::createFromFormat(
                    'Y-m-d H:i',
                    $today . ' ' . $feedTime,
                    $timezone
                );

                $this->info("  - feed_time={$feedTime}, scheduledAt={$scheduledAt->format('Y-m-d H:i:s')}");

                if ($now->lt($scheduledAt) || $now->gt($scheduledAt->copy()->addMinutes(60))) {
                    $this->info("    Skip time: di luar jendela 60 menit");
                    continue;
                }

                $scheduledFor = $scheduledAt->format('Y-m-d H:i:00');

                $command = FeedCommand::firstOrCreate(
                    [
                        'device_id' => $schedule->device_id,
                        'feeding_schedule_id' => $schedule->id,
                        'command_type' => 'feed_now',
                        'scheduled_for' => $scheduledFor,
                    ],
                    [
                        'source' => 'schedule',
                        'status' => 'pending',
                        'notes' => 'Command otomatis dari jadwal: ' . $schedule->name,
                    ]
                );

                if ($command->wasRecentlyCreated) {
                    $created++;
                    $this->info("    Command dibuat untuk schedule {$schedule->id} pada {$scheduledFor}");
                } else {
                    $this->info("    Command sudah ada sebelumnya");
                }
            }
        }

        $this->info("Selesai. Total command baru: {$created}");

        return self::SUCCESS;
    }
}