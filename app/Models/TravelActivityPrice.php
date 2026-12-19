<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TravelActivityPrice extends Model
{
    protected $fillable = [
        'travel_activity_id',
        'season_start',
        'season_end',
        'adult_rate',
        'child_rate',
        'currency',
    ];

    protected function casts(): array
    {
        return [
            'season_start' => 'date',
            'season_end' => 'date',
            'adult_rate' => 'decimal:2',
            'child_rate' => 'decimal:2',
        ];
    }

    public function travelActivity(): BelongsTo
    {
        return $this->belongsTo(TravelActivity::class);
    }
}
