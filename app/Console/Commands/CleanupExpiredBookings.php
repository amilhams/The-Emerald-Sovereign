<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;

class CleanupExpiredBookings extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'booking:cleanup';

    /**
     * The console command description.
     */
    protected $description = 'Auto-expire unpaid bookings and auto-checkout past reservations';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== Booking Cleanup ===');

        // 1. Expire unpaid bookings yang melewati batas waktu pembayaran
        $this->expireUnpaidBookings();

        // 2. Auto-checkout booking yang tanggal check_out-nya sudah lewat
        $this->autoCheckoutPastBookings();

        return 0;
    }

    /**
     * Tandai expired pada booking pending_payment yang sudah melewati batas waktu pembayaran.
     */
    private function expireUnpaidBookings()
    {
        $expiredBookings = Booking::where('status', 'pending_payment')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->get();

        if ($expiredBookings->isEmpty()) {
            $this->line('  No expired bookings found.');
            return;
        }

        $count = 0;
        foreach ($expiredBookings as $booking) {
            $booking->status = 'expired';
            $booking->save();

            $count++;
            $this->line("  Expired: #{$booking->booking_code} (created {$booking->created_at->diffForHumans()})");
        }

        $this->info("✓ {$count} expired booking(s) cleaned up.");
    }

    /**
     * Ubah status confirmed menjadi checked_out jika tanggal check_out sudah lewat.
     * Ini membebaskan stok kamar secara otomatis.
     */
    private function autoCheckoutPastBookings()
    {
        $today = now()->format('Y-m-d');

        $pastBookings = Booking::whereIn('status', ['confirmed', 'CONFIRMED'])
            ->where('check_out', '<=', $today)
            ->get();

        if ($pastBookings->isEmpty()) {
            $this->line('  No bookings to auto-checkout.');
            return;
        }

        $count = 0;
        foreach ($pastBookings as $booking) {
            $booking->status = 'checked_out';
            $booking->save();

            $count++;
            $this->line("  Checked out: #{$booking->booking_code} ({$booking->room->room_number}, {$booking->check_in} - {$booking->check_out})");
        }

        $this->info("✓ {$count} booking(s) auto-checked-out. Room stock released.");
    }
}
