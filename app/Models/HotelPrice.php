<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelPrice extends Model
{
    protected $fillable = [
        'hotel_id',
        'room_type',
        'meal_plan',
        'season_start',
        'season_end',
        'rate',
        'extra_bed_rate',
        'currency',
    ];

    protected function casts(): array
    {
        return [
            'season_start' => 'date',
            'season_end' => 'date',
            'rate' => 'decimal:2',
            'extra_bed_rate' => 'decimal:2',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }
}
