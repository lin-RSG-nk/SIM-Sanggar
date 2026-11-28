<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'rate_code',
    'class_id',
    'price',
    'effective_from',
    'effective_until',
    'status',
    'notes',
])]
class ClassRate extends Model
{
    public function studioClass(): BelongsTo
    {
        return $this->belongsTo(StudioClass::class, 'class_id');
    }

    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'effective_from' => 'date',
            'effective_until' => 'date',
        ];
    }
}
