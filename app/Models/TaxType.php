<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxType extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'percentage',
        'is_inclusive',
        'is_active',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:2',
            'is_inclusive' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
