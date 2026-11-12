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
        'price_difference' => 'decimal:2',
        'requested_at'     => 'datetime',
        'decided_at'       => 'datetime',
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

    public function decidedBy()
    {
        return $this->belongsTo(User::class, 'decided_by');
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

    /**
     * Apakah ada biaya tambahan yang perlu dibayar customer?
     */
    public function hasSurcharge(): bool
    {
        return $this->price_difference > 0;
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }
}

