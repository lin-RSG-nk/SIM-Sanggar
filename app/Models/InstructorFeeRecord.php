<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'instructor_id',
    'class_schedule_id',
    'compensation_rule_id',
    'session_date',
    'calculation_type',
    'fixed_amount',
    'percentage',
    'revenue_basis',
    'pay_per_class_revenue',
    'membership_revenue',
    'revenue_basis_amount',
    'fee_amount',
    'status',
    'approved_by',
    'approved_at',
    'paid_at',
    'notes',
])]
class InstructorFeeRecord extends Model
{
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    public function classSchedule(): BelongsTo
    {
        return $this->belongsTo(ClassSchedule::class);
    }

    public function compensationRule(): BelongsTo
    {
        return $this->belongsTo(InstructorCompensationRule::class, 'compensation_rule_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'fixed_amount' => 'decimal:2',
            'percentage' => 'decimal:2',
            'pay_per_class_revenue' => 'decimal:2',
            'membership_revenue' => 'decimal:2',
            'revenue_basis_amount' => 'decimal:2',
            'fee_amount' => 'decimal:2',
            'approved_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }
}
