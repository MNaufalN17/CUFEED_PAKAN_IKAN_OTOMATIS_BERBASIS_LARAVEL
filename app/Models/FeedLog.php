<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedLog extends Model
{
    protected $fillable = [
        'device_id',
        'feeding_schedule_id',
        'feed_command_id',
        'source',
        'executed_at',
        'result',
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

    public function command(): BelongsTo
    {
        return $this->belongsTo(FeedCommand::class, 'feed_command_id');
    }
}