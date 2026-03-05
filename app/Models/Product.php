<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'company',
        'type',
        'sector',
        'commission_rate',
        'meta',
        'is_active',
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'meta' => 'array',
        'is_active' => 'boolean',
    ];
}
