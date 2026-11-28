<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisitSession extends Model
{
    protected $fillable = [
        'session_name',
        'start_time',
        'end_time',
        'max_quota',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'max_quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(VisitBooking::class);
    }
}
