<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentType extends Model
{
    protected $fillable = [
        'name',
        'destinations',
        'is_required',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'destinations' => 'array',
            'is_required' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
