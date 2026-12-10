<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'room_type_id' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Accessor
    |--------------------------------------------------------------------------
    */

    public function getNameAttribute()
    {
        return $this->roomType?->name ?? 'Suite Room';
    }

    public function getImageUrlAttribute()
    {
        return $this->roomType?->image_url ?: '/images/the-emerald-sovereign-riverside-villa.jpg';
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    /**
     * Cek apakah unit kamar ini tersedia di rentang tanggal yang diminta.
     * Aturan interval [check_in, check_out):
     * check_out bukan malam yang ditempati, jadi adjacent booking tidak bentrok.
     *
     * @param  string   $checkIn          format Y-m-d
     * @param  string   $checkOut         format Y-m-d
     * @param  int|null $excludeBookingId abaikan booking tertentu (untuk reschedule)
     */
    public function isAvailableForDates(string $checkIn, string $checkOut, ?int $excludeBookingId = null): bool
    {
        $query = $this->bookings()
            ->whereIn('status', ['pending_payment', 'confirmed', 'checked_in'])
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn);

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query->doesntExist();
    }

    /**
     * Scope: unit kamar yang operasional (bukan maintenance).
     */
    public function scopeOperational($query)
    {
        return $query->where('status', '!=', 'maintenance');
    }
}
