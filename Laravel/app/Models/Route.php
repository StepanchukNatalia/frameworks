<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = [
        'name',
        'description',
        'destination',
        'duration',
    ];

    public function excursions()
    {
        return $this->hasMany(Excursion::class);
    }
}