<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Cancellation;
use App\Models\Refund;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CancellationService
{
    /**
     * Memeriksa apakah booking memenuhi syarat untuk dibatalkan.
     * Syarat:
     * - Status booking confirmed/paid
     * - Belum check-in
     * - Belum pernah dibatalkan / tidak sedang menunggu pembatalan
     */
    public function canCancel(Booking $booking): bool
    {
        if (!$booking->isConfirmed()) {
            return false;
        }

        // Cek apakah sudah ada pengajuan pembatalan yang pending atau success
        $hasCancellation = $booking->cancellations()
            ->whereIn('status', ['pending', 'success', 'submitted', 'approved'])
            ->exists();

        if ($hasCancellation) {
            return false;
        }

        return true;
    }

    /**
     * Menghitung kelayakan refund dan nominalnya.
     * Sesuai ketentuan:
     * - Pembatalan paling lambat H-2 sebelum check-in (cut-off pergantian hari kalender 00:00).
     * - Jika >= H-2: Berhak refund, dipotong 10% dari biaya payment (Refund = 90%).
     * - Jika H-1 atau hari-H: Tidak mendapatkan refund (Refund = 0%).
     */
    public function calculateRefundPolicy(Booking $booking): array
    {
        $today = Carbon::today();
        $checkInDate = Carbon::parse($booking->check_in)->startOfDay();

        // Selisih hari (H-x)
        $daysBeforeCheckIn = $today->diffInDays($checkInDate, false);

        $successfulPayment = $booking->successfulPayment ?? $booking->payments()->where('internal_status', 'paid')->latest()->first();
        $paidAmount = $successfulPayment ? (float) $successfulPayment->gross_amount : (float) $booking->total_price;

        $isEligible = $daysBeforeCheckIn >= 2;
        $refundPercentage = $isEligible ? 90 : 0;
        $penaltyPercentage = $isEligible ? 10 : 100;

        $adminFee = $isEligible ? 5000 : 0; // Flat Rp 5.000 biaya administrasi perbankan

        $penaltyAmount = $paidAmount * ($penaltyPercentage / 100);
        $refundAmount = $isEligible ? max(0, ($paidAmount * 0.9) - $adminFee) : 0;

        return [
            'days_before_check_in' => $daysBeforeCheckIn,
            'is_eligible'          => $isEligible,
            'paid_amount'          => $paidAmount,
            'refund_percentage'    => $refundPercentage,
            'penalty_percentage'   => $penaltyPercentage,
            'penalty_amount'       => $penaltyAmount,
            'admin_fee'            => $adminFee,
            'refund_amount'        => $refundAmount,
            'tier_label'           => $isEligible ? "Tier H-{$daysBeforeCheckIn} (Lolos H-2)" : "Terlambat (< H-2)",
        ];
    }

    /**
     * Memproses permohonan pembatalan oleh tamu.
     */
    public function requestCancellation(Booking $booking, array $payload): array
    {
        if (!$this->canCancel($booking)) {
            throw new \Exception('Reservasi ini tidak dapat dibatalkan.');
        }

        $policy = $this->calculateRefundPolicy($booking);

        return DB::transaction(function () use ($booking, $payload, $policy) {
            // 1. Simpan pengajuan pembatalan dengan status pending
            $cancellation = Cancellation::create([
                'booking_id'   => $booking->id,
                'requested_by' => $booking->guest->email ?? $payload['requested_by'] ?? 'guest',
                'reason'       => $payload['reason'] ?? 'Permintaan pembatalan oleh tamu',
                'status'       => Cancellation::STATUS_PENDING,
                'requested_at' => now(),
            ]);

            // 2. Jika ada payment dan nominal refund > 0 (atau jika memilih refund method)
            $successfulPayment = $booking->successfulPayment ?? $booking->payments()->where('internal_status', 'paid')->latest()->first();
            $refund = null;

            if ($policy['is_eligible'] && $successfulPayment) {
                $refund = Refund::create([
                    'payment_id'          => $successfulPayment->id,
                    'cancellation_id'     => $cancellation->id,
                    'amount'              => $policy['refund_amount'],
                    'refund_method'       => $payload['refund_method'] ?? 'bank_transfer',
                    'bank_name'           => $payload['bank_name'] ?? null,
                    'account_number'      => $payload['account_number'] ?? null,
                    'account_holder_name' => $payload['account_holder_name'] ?? null,
                    'user_notes'          => $payload['user_notes'] ?? null,
                    'status'              => 'submitted',
                    'requested_at'        => now(),
                ]);
            }

            return [
                'cancellation' => $cancellation,
                'refund'       => $refund,
                'policy'       => $policy,
            ];
        });
    }

    /**
     * Admin approve pembatalan (status success) dan melepaskan kamar serta menyelesaikan refund.
     */
    public function approveCancellation(Cancellation $cancellation, int $adminId, ?string $reason = null): Cancellation
    {
        return DB::transaction(function () use ($cancellation, $adminId, $reason) {
            $cancellation->update([
                'status'          => Cancellation::STATUS_SUCCESS,
                'decided_by'      => $adminId,
                'decision_reason' => $reason ?? 'Pembatalan disetujui oleh admin.',
                'decided_at'      => now(),
            ]);

            // Ubah status booking menjadi cancelled agar kamar terlepas
            $booking = $cancellation->booking;
            $booking->update([
                'status' => Booking::STATUS_CANCELLED,
            ]);

            // Update status refund terkait menjadi success (karena admin sudah double check & konfirmasi transfer)
            $cancellation->refunds()->whereIn('status', ['submitted', 'processing', 'pending'])->update([
                'status'       => 'success',
                'processed_by' => $adminId,
                'processed_at' => now(),
            ]);

            return $cancellation;
        });
    }
}
