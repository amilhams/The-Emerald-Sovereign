<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded = [];

    protected $casts = [
        'expires_at' => 'datetime',
        'check_in'   => 'date',
        'check_out'  => 'date',
        'total_price'=> 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Status Constants
    |--------------------------------------------------------------------------
    */

    const STATUS_PENDING     = 'pending_payment';
    const STATUS_CONFIRMED   = 'confirmed';
    const STATUS_CHECKED_IN  = 'checked_in';
    const STATUS_CHECKED_OUT = 'checked_out';
    const STATUS_CANCELLED   = 'cancelled';
    const STATUS_EXPIRED     = 'expired';

    /** Status yang dianggap "aktif" / menahan unit kamar */
    const ACTIVE_STATUSES = ['pending_payment', 'confirmed', 'checked_in'];

    /** Status yang dianggap "pembayaran berhasil" */
    const PAID_STATUSES = ['confirmed', 'checked_in', 'checked_out'];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    /**
     * Semua percobaan pembayaran (1:N).
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Pembayaran yang paling baru (helper).
     */
    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    /**
     * Pembayaran yang berhasil (internal_status = paid).
     */
    public function successfulPayment()
    {
        return $this->hasOne(Payment::class)->where('internal_status', 'paid')->latestOfMany();
    }

    public function cancellations()
    {
        return $this->hasMany(Cancellation::class);
    }

    public function reschedules()
    {
        return $this->hasMany(Reschedule::class);
    }

    public function refunds()
    {
        return $this->hasManyThrough(Refund::class, Payment::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function stayRecord()
    {
        return $this->hasOne(StayRecord::class);
    }

    public function notificationLogs()
    {
        return $this->hasMany(NotificationLog::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper — Status
    |--------------------------------------------------------------------------
    */

    public function isPendingPayment(): bool  { return $this->status === self::STATUS_PENDING; }
    public function isConfirmed(): bool        { return $this->status === self::STATUS_CONFIRMED; }
    public function isCheckedIn(): bool        { return $this->status === self::STATUS_CHECKED_IN; }
    public function isCheckedOut(): bool       { return $this->status === self::STATUS_CHECKED_OUT; }
    public function isCancelled(): bool        { return $this->status === self::STATUS_CANCELLED; }
    public function isExpired(): bool
    {
        if ($this->status === self::STATUS_EXPIRED) return true;

        return $this->status === self::STATUS_PENDING
            && $this->expires_at
            && now()->greaterThan($this->expires_at);
    }

    public function isPaid(): bool
    {
        return in_array($this->status, self::PAID_STATUSES);
    }

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper — Kalkulasi
    |--------------------------------------------------------------------------
    */

    public function calculateNights(): int
    {
        return max(1, $this->check_in->diffInDays($this->check_out));
    }

    /*
    |--------------------------------------------------------------------------
    | Helper — Eligibility
    |--------------------------------------------------------------------------
    */

    /**
     * Apakah booking ini bisa diajukan cancellation?
     * Default: hanya jika status confirmed dan check_in belum lewat cutoff.
     * Cutoff: H-2 (sementara, ikuti kebijakan hotel).
     */
    public function canBeCancelled(int $cutoffDays = 2): bool
    {
        if (!$this->isConfirmed()) return false;

        $cutoffDate = now()->addDays($cutoffDays)->startOfDay();
        return $this->check_in->greaterThan($cutoffDate);
    }

    /**
     * Apakah booking ini bisa diajukan reschedule?
     * Default: hanya jika status confirmed dan H-5 sebelum check_in.
     */
    public function canBeRescheduled(int $cutoffDays = 5): bool
    {
        if (!$this->isConfirmed()) return false;

        $cutoffDate = now()->addDays($cutoffDays)->startOfDay();
        return $this->check_in->greaterThan($cutoffDate);
    }

    /*
    |--------------------------------------------------------------------------
    | Scope
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->whereIn('status', self::ACTIVE_STATUSES);
    }

    public function scopePendingPayment($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', self::STATUS_CONFIRMED);
    }

    public function scopeExpiredPending($query)
    {
        return $query->where('status', self::STATUS_PENDING)
                     ->whereNotNull('expires_at')
                     ->where('expires_at', '<', now());
    }
}
