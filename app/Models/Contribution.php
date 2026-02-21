<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contribution extends Model
{
    protected $fillable = [
        'city_id',
        'contributor_name',
        'contributor_email',
        'description',
        'tips',
        'status',
        'flag_count',
        'ip_address',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(ContributionPrice::class);
    }
}
