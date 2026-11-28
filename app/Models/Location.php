<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'name',
        'area_or_building',
        'description',
    ];

    public function routes(): HasMany
    {
        return $this->hasMany(TopicLocationRoute::class);
    }

    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(Topic::class, 'topic_location_routes')
            ->withPivot('step_order');
    }
}
