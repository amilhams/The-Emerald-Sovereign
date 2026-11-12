<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $guarded = [];

    protected $casts = [
        'gross_amount'     => 'decimal:2',
        'paid_at'          => 'datetime',
        'expires_at'       => 'datetime',
        'payload_response' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Status Constants
    |--------------------------------------------------------------------------
    */

    // Gateway status (mentah dari Midtrans)
    const GW_PENDING    = 'pending';
    const GW_SETTLEMENT = 'settlement';
    const GW_CAPTURE    = 'capture';
    const GW_DENY       = 'deny';
    const GW_EXPIRE     = 'expire';
    const GW_CANCEL     = 'cancel';
    const GW_REFUND     = 'refund';

    // Internal status
    const INT_PENDING   = 'pending';
    const INT_PAID      = 'paid';
    const INT_FAILED    = 'failed';
    const INT_EXPIRED   = 'expired';
    const INT_REFUNDED  = 'refunded';

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper — Status
    |--------------------------------------------------------------------------
    */

    public function isPaid(): bool
    {
        return $this->internal_status === self::INT_PAID;
    }

    public function isPending(): bool
    {
        return $this->internal_status === self::INT_PENDING;
    }

    public function isFailed(): bool
    {
        return $this->internal_status === self::INT_FAILED;
    }

    public function isExpired(): bool
    {
        return $this->internal_status === self::INT_EXPIRED;
    }

    public function isRefunded(): bool
    {
        return $this->internal_status === self::INT_REFUNDED;
    }

    /**
     * Apakah pembayaran ini sukses TERVERIFIKASI?
     * Pastikan gateway_status juga settlement/capture, bukan hanya internal.
     */
    public function isVerifiedSuccessful(): bool
    {
        return $this->internal_status === self::INT_PAID
            && in_array($this->gateway_status, [self::GW_SETTLEMENT, self::GW_CAPTURE]);
    }

    /**
     * Map gateway status dari Midtrans ke internal status.
     */
    public static function mapGatewayToInternal(string $gatewayStatus, ?string $fraudStatus = null): string
    {
        return match ($gatewayStatus) {
            'settlement'          => self::INT_PAID,
            'capture'             => $fraudStatus === 'accept' ? self::INT_PAID : self::INT_PENDING,
            'pending'             => self::INT_PENDING,
            'deny', 'cancel',
            'failure'             => self::INT_FAILED,
            'expire'              => self::INT_EXPIRED,
            'refund',
            'partial_refund'      => self::INT_REFUNDED,
            default               => self::INT_PENDING,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Scope
    |--------------------------------------------------------------------------
    */

    public function scopePaid($query)
    {
        return $query->where('internal_status', self::INT_PAID);
    }

    public function scopePending($query)
    {
        return $query->where('internal_status', self::INT_PENDING);
    }
}
