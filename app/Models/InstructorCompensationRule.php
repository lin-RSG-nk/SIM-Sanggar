<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'instructor_id',
    'class_id',
    'calculation_type',
    'fixed_amount',
    'percentage',
    'revenue_basis',
    'effective_from',
    'effective_until',
    'status',
    'notes',
])]
class InstructorCompensationRule extends Model
{
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    public function studioClass(): BelongsTo
    {
        return $this->belongsTo(StudioClass::class, 'class_id');
    }

    public function feeRecords(): HasMany
    {
        return $this->hasMany(InstructorFeeRecord::class, 'compensation_rule_id');
    }

    protected function casts(): array
    {
        return [
            'fixed_amount' => 'decimal:2',
            'percentage' => 'decimal:2',
            'effective_from' => 'date',
            'effective_until' => 'date',
        ];
    }
}
