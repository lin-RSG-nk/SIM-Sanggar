<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'class_id',
    'instructor_id',
    'day_of_week',
    'start_time',
    'end_time',
    'capacity',
    'location',
    'status',
    'notes',
])]
class ClassSchedule extends Model
{
    public function studioClass(): BelongsTo
    {
        return $this->belongsTo(StudioClass::class, 'class_id');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}