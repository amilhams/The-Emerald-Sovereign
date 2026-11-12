<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $guarded = [];

    protected $casts = [
        'base_price' => 'decimal:2',
        'capacity'   => 'integer',
    ];

    /**
     * Unit-unit kamar yang termasuk tipe ini.
     */
    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    /**
     * Unit kamar yang tersedia (status available).
     */
    public function availableRooms()
    {
        return $this->hasMany(Room::class)->where('status', 'available');
    }
}

