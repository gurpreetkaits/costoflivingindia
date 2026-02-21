<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CostSource extends Model
{
    protected $fillable = [
        'cost_item_id', 'source_name', 'source_url', 'source_type', 'collected_at',
    ];

    protected $casts = [
        'collected_at' => 'date',
    ];

    public function costItem(): BelongsTo
    {
        return $this->belongsTo(CostItem::class);
    }
}
