<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'class_code',
    'name',
    'description',
    'duration_minutes',
    'status',
])]
class StudioClass extends Model
{
    protected $table = 'classes';

    public function schedules(): HasMany
    {
        return $this->hasMany(ClassSchedule::class, 'class_id');
    }

    public function rates(): HasMany
    {
        return $this->hasMany(ClassRate::class, 'class_id');
    }
}