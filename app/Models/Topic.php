<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Topic extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'estimated_minutes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'estimated_minutes' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function routes(): HasMany
    {
        return $this->hasMany(TopicLocationRoute::class)->orderBy('step_order');
    }

    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'topic_location_routes')
            ->withPivot('step_order')
            ->orderBy('topic_location_routes.step_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(VisitBooking::class);
    }
}
