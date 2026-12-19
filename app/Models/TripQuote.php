<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripQuote extends Model
{
    protected $fillable = [
        'trip_id',
        'quote_code',
        'title',
        'status',
        'total_amount',
        'valid_until',
        'itinerary',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'valid_until' => 'date',
            'itinerary' => 'array',
        ];
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}
