<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    protected $guarded = [];

    protected $casts = [
        'amount'           => 'decimal:2',
        'requested_at'     => 'datetime',
        'processed_at'     => 'datetime',
        'response_payload' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function cancellation()
    {
        return $this->belongsTo(Cancellation::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    public function isSuccess(): bool    { return $this->status === 'success'; }
    public function isProcessing(): bool { return $this->status === 'processing'; }
    public function isFailed(): bool     { return $this->status === 'failed'; }
    public function isRejected(): bool   { return $this->status === 'rejected'; }

    /**
     * Jangan tampilkan sebagai "berhasil" jika masih processing.
     * Status diproses BUKAN berarti berhasil.
     */
    public function isConfirmedSuccess(): bool
    {
        return $this->status === 'success' && !empty($this->gateway_refund_id);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['submitted', 'processing']);
    }
}

