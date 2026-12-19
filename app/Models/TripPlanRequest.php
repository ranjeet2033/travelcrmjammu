<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripPlanRequest extends Model
{
    protected $fillable = [
        'request_code',
        'guest_name',
        'email',
        'phone',
        'destination_id',
        'trip_source_id',
        'assigned_user_id',
        'travel_date',
        'nights',
        'adults',
        'children',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
        ];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(TripSource::class, 'trip_source_id');
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }
}
