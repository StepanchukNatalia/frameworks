<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Excursion extends Model
{
    protected $fillable = [
        'name',
        'date',
        'price',
        'route_id',
        'guide_id',
    ];

    protected $casts = [
        'date' => 'datetime',
        'price' => 'decimal:2',
    ];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function guide()
    {
        return $this->belongsTo(Guide::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}