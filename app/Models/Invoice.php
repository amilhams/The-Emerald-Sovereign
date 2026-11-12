<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $guarded = [];

    protected $casts = [
        'total_cost' => 'decimal:2',
        'issued_at'  => 'datetime',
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

    public function isInvoice(): bool  { return $this->document_type === 'invoice'; }
    public function isReceipt(): bool  { return $this->document_type === 'receipt'; }

    public function hasFile(): bool    { return !empty($this->file_path); }

    /**
     * Generate nomor invoice unik.
     * Format: INV-YYYYMMDD-XXXXX
     */
    public static function generateNumber(string $type = 'invoice'): string
    {
        $prefix = $type === 'receipt' ? 'RCP' : 'INV';
        $date   = now()->format('Ymd');
        $count  = static::whereDate('created_at', today())->count() + 1;

        return $prefix . '-' . $date . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }

    public function scopeInvoices($query)
    {
        return $query->where('document_type', 'invoice');
    }

    public function scopeReceipts($query)
    {
        return $query->where('document_type', 'receipt');
    }
}

