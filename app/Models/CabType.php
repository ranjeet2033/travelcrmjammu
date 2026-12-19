<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CabType extends Model
{
    protected $fillable = [
        'name',
        'seating_capacity',
        'luggage_capacity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
