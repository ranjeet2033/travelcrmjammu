<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    protected $fillable = [
        'trip_code',
        'guest_name',
        'email',
        'phone',
        'destination',
        'destination_id',
        'trip_source_id',
        'assigned_user_id',
        'status',
        'start_date',
        'end_date',
        'nights',
        'adults',
        'children',
        'total_amount',
        'received_amount',
        'due_amount',
        'notes',
        'tags',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'total_amount' => 'decimal:2',
            'received_amount' => 'decimal:2',
            'due_amount' => 'decimal:2',
            'tags' => 'array',
        ];
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function tripDestination(): BelongsTo
    {
        return $this->belongsTo(Destination::class, 'destination_id');
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(TripSource::class, 'trip_source_id');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(TripQuote::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function mailMessages(): HasMany
    {
        return $this->hasMany(MailMessage::class);
    }
}
