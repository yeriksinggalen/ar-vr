<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DestinationHotspot extends Model
{
    protected $fillable = [
        'destination_id',
        'title',
        'type',
        'description',
        'position_x',
        'position_y',
        'position_z',
        'color',
    ];

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
