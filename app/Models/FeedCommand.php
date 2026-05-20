<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedCommand extends Model
{
    protected $fillable = [
        'device_id',
        'feeding_schedule_id',
        'command_type',
        'source',
        'scheduled_for',
        'status',
        'executed_at',
        'notes',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(FeedingSchedule::class, 'feeding_schedule_id');
    }
}