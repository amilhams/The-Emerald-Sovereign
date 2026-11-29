<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $guarded = [];

    /*
    |--------------------------------------------------------------------------
    | Relasi & Accessor
    |--------------------------------------------------------------------------
    */

    public function getNameAttribute()
    {
        return $this->full_name ?? null;
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}

