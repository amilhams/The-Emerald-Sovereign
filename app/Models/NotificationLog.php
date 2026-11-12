<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Log pengiriman email otomatis.
 * Nama model: NotificationLog (menghindari konflik dengan facade Notification Laravel)
 * Nama tabel: notification_logs
 */
class NotificationLog extends Model
{
    protected $table    = 'notification_logs';
    protected $guarded  = [];

    protected $casts = [
        'sent_at'     => 'datetime',
        'retry_count' => 'integer',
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

    public function isSent(): bool   { return $this->delivery_status === 'sent'; }
    public function isFailed(): bool { return $this->delivery_status === 'failed'; }
    public function isPending(): bool{ return $this->delivery_status === 'pending'; }

    public function scopeFailed($query)
    {
        return $query->where('delivery_status', 'failed');
    }

    public function scopePending($query)
    {
        return $query->where('delivery_status', 'pending');
    }
}

