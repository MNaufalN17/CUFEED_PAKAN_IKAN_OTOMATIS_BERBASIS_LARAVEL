<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedingScheduleTime extends Model
{
    protected $fillable = [
        'feeding_schedule_id',
        'feed_time',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(FeedingSchedule::class, 'feeding_schedule_id');
    }
}