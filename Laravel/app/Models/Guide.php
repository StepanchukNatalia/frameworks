<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'language',
    ];

    public function excursions()
    {
        return $this->hasMany(Excursion::class);
    }
}