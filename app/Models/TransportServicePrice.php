<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransportServicePrice extends Model
{
    protected $fillable = [
        'transport_service_id',
        'season_start',
        'season_end',
        'rate',
        'currency',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'season_start' => 'date',
            'season_end' => 'date',
            'rate' => 'decimal:2',
        ];
    }

    public function transportService(): BelongsTo
    {
        return $this->belongsTo(TransportService::class);
    }
}
