<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationItem extends Model
{
    protected $fillable = [
        'module',
        'title',
        'code',
        'description',
        'meta',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
