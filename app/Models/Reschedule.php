<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reschedule extends Model
{
    protected $guarded = [];

    protected $casts = [
        'old_check_in'     => 'date',
        'old_check_out'    => 'date',
        'new_check_in'     => 'date',
        'new_check_out'    => 'date',
        'requested_at'     => 'datetime',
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

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    public function isSubmitted(): bool  { return $this->status === 'submitted'; }
    public function isApproved(): bool   { return $this->status === 'approved'; }
    public function isRejected(): bool   { return $this->status === 'rejected'; }
    public function isCompleted(): bool  { return $this->status === 'completed'; }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }
}

