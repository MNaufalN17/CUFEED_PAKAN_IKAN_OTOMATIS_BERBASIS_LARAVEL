<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeedingSchedule extends Model
{
    protected $fillable = [
        'device_id',
        'name',
        'schedule_type',
        'repeat_mode',
        'start_date',
        'end_date',
        'timezone',
        'is_active',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function times(): HasMany
    {
        return $this->hasMany(FeedingScheduleTime::class);
    }

    public function days(): HasMany
    {
        return $this->hasMany(FeedingScheduleDay::class);
    }

    public function feedCommands(): HasMany
    {
        return $this->hasMany(FeedCommand::class, 'feeding_schedule_id');
    }

    public function feedLogs(): HasMany
    {
        return $this->hasMany(FeedLog::class, 'feeding_schedule_id');
    }
}