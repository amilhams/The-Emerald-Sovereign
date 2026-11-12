<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StayRecord extends Model
{
    protected $guarded = [];

    protected $casts = [
        'check_in_time'  => 'datetime',
        'check_out_time' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function checkInAdmin()
    {
        return $this->belongsTo(User::class, 'check_in_admin_id');
    }

    public function checkOutAdmin()
    {
        return $this->belongsTo(User::class, 'check_out_admin_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    public function isExpected(): bool  { return $this->stay_status === 'expected'; }
    public function isCheckedIn(): bool { return $this->stay_status === 'checked_in'; }
    public function isCheckedOut(): bool{ return $this->stay_status === 'checked_out'; }

    /**
     * Apakah bisa dilakukan check-in?
     * Hanya bisa jika stay_status masih 'expected'.
     */
    public function canCheckIn(): bool
    {
        return $this->stay_status === 'expected' && is_null($this->check_in_time);
    }

    /**
     * Apakah bisa dilakukan check-out?
     * Hanya bisa setelah check-in dan belum check-out.
     */
    public function canCheckOut(): bool
    {
        return $this->stay_status === 'checked_in' && !is_null($this->check_in_time) && is_null($this->check_out_time);
    }
}

