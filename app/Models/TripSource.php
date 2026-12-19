<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TripSource extends Model
{
    protected $fillable = [
        'name',
        'source_type',
        'short_name',
        'channel',
        'tags',
        'teams',
        'contact_name',
        'contact_email',
        'phone_code',
        'contact_phone',
        'city',
        'state',
        'country',
        'pin_code',
        'street_address',
        'locality',
        'landmark',
        'billing_name',
        'billing_details',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'teams' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }
}
