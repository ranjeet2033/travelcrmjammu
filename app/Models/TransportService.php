<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportService extends Model
{
    protected $fillable = [
        'supplier_id',
        'destination_id',
        'cab_type_id',
        'title',
        'description',
        'capacity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function cabType(): BelongsTo
    {
        return $this->belongsTo(CabType::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(TransportServicePrice::class);
    }
}
