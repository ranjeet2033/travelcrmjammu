<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Team extends Model
{
    protected $fillable = [
        'organization_id',
        'name',
        'description',
        'members',
        'managers',
        'destinations',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'members' => 'array',
            'managers' => 'array',
            'destinations' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
