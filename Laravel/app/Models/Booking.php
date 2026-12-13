<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_date',
        'status',
        'tourist_id',
        'excursion_id',
    ];

    protected $casts = [
        'booking_date' => 'datetime',
    ];

    public function tourist()
    {
        return $this->belongsTo(Tourist::class);
    }

    public function excursion()
    {
        return $this->belongsTo(Excursion::class);
    }
}