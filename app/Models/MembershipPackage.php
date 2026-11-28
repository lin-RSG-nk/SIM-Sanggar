<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'package_code',
    'name',
    'description',
    'price',
    'validity_days',
    'class_quota',
    'status',
])]
class MembershipPackage extends Model
{
    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'validity_days' => 'integer',
            'class_quota' => 'integer',
        ];
    }
}
