<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    protected $fillable = [
        'name',
        'device_code',
        'api_token',
        'location',
        'is_active',
        'last_seen_at',
    ];

    public function telemetries(): HasMany
    {
        return $this->hasMany(Telemetry::class);
    }

    public function feedingSchedules(): HasMany
    {
        return $this->hasMany(FeedingSchedule::class);
    }

    public function feedCommands(): HasMany
    {
        return $this->hasMany(FeedCommand::class);
    }

    public function feedLogs(): HasMany
    {
        return $this->hasMany(FeedLog::class);
    }
}