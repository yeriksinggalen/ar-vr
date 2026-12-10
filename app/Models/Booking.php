<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'destination_id',
        'booking_code',
        'visitor_name',
        'visitor_email',
        'visitor_phone',
        'visitor_type',
        'visit_date',
        'quantity',
        'total_price',
        'experience_source',
        'notes',
        'status',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
