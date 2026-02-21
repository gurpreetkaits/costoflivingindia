<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    protected $fillable = [
        'name', 'slug', 'state_id', 'tier', 'latitude', 'longitude',
        'population', 'description', 'image_url', 'overall_index', 'is_contributed',
    ];

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function costItems(): HasMany
    {
        return $this->hasMany(CostItem::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
