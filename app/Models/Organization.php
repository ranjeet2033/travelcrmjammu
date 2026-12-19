<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = [
        'name',
        'legal_name',
        'email',
        'phone',
        'website',
        'address',
        'timezone',
        'default_currency',
        'markup_percentage',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'markup_percentage' => 'decimal:2',
            'settings' => 'array',
        ];
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }
}
