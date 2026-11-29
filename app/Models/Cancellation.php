<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancellation extends Model
{
    const STATUS_PENDING = 'pending';
    const STATUS_SUCCESS = 'success';

    protected $guarded = [];

    protected $casts = [
        'requested_at' => 'datetime',
        'decided_at'   => 'datetime',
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

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    public function isPending(): bool   { return in_array($this->status, ['pending', 'submitted']); }
    public function isSuccess(): bool   { return in_array($this->status, ['success', 'approved']); }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['pending', 'submitted']);
    }

    public function scopeSuccess($query)
    {
        return $query->whereIn('status', ['success', 'approved']);
    }
}
