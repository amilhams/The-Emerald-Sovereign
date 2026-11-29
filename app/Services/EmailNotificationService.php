<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\NotificationLog;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EmailNotificationService
{
    /**
     * Kirim email secara aman dan catat ke tabel notification_logs.
     * Mencegah kegagalan SMTP membatalkan transaksi utama dan mencegah pengiriman duplikat.
     *
     * @param Booking $booking Model Booking terkait
     * @param string $type Jenis notifikasi (booking_created, payment_confirmed, cancellation_requested, cancellation_approved, cancellation_rejected, reschedule_requested, reschedule_approved, reschedule_rejected)
     * @param Mailable $mailable Objek Mailable Laravel yang akan dikirim
     * @param string|null $recipient Email penerima (default: email tamu dari booking)
     * @param bool $forceSend Apakah boleh dikirim ulang meskipun sudah pernah terkirim? (default: false)
     * @return NotificationLog|null
     */
    public function send(
        Booking $booking,
        string $type,
        Mailable $mailable,
        ?string $recipient = null,
        bool $forceSend = false
    ): ?NotificationLog {
        $recipientEmail = $recipient ?? $booking->guest_email ?? $booking->guest->email ?? null;

        if (!$recipientEmail) {
            Log::warning("EmailNotificationService: Gagal mengirim email [{$type}], recipient email tidak ditemukan.", [
                'booking_id'   => $booking->id,
                'booking_code' => $booking->booking_code,
            ]);
            return null;
        }

        // 1. Idempotency Check: Cegah pengiriman email ganda yang sudah berstatus 'sent'
        if (!$forceSend) {
            $alreadySent = NotificationLog::where('booking_id', $booking->id)
                ->where('type', $type)
                ->where('delivery_status', 'sent')
                ->exists();

            if ($alreadySent) {
                Log::info("EmailNotificationService: Email [{$type}] untuk booking #{$booking->booking_code} sudah pernah terkirim. Pengiriman dilewati (idempoten).");
                return null;
            }
        }

        // Tentukan subject dari mailable atau envelope
        $subject = $mailable->envelope()->subject ?? "Notification for Booking #{$booking->booking_code}";

        // 2. Catat log dengan status awal 'pending'
        $log = NotificationLog::create([
            'booking_id'      => $booking->id,
            'recipient_email' => $recipientEmail,
            'subject'         => $subject,
            'type'            => $type,
            'delivery_status' => 'pending',
            'sent_at'         => null,
            'error_message'   => null,
            'retry_count'     => 0,
        ]);

        // 3. Eksekusi pengiriman email dengan error handling ketat
        try {
            Mail::to($recipientEmail)->send($mailable);

            // Update log menjadi 'sent'
            $log->update([
                'delivery_status' => 'sent',
                'sent_at'         => now(),
                'error_message'   => null,
            ]);

            Log::info("EmailNotificationService: Berhasil mengirim [{$type}] ke [{$recipientEmail}] untuk booking #{$booking->booking_code}");
            return $log;

        } catch (Throwable $e) {
            // Sanitasi pesan error agar tidak membocorkan data sensitif
            $sanitizedError = substr($e->getMessage(), 0, 1000);

            $log->update([
                'delivery_status' => 'failed',
                'error_message'   => $sanitizedError,
                'retry_count'     => $log->retry_count + 1,
            ]);

            // Catat error di file log aplikasi, JANGAN re-throw agar transaksi booking/pembayaran tetap aman
            Log::error("EmailNotificationService: Gagal mengirim [{$type}] ke [{$recipientEmail}]: " . $e->getMessage(), [
                'booking_code' => $booking->booking_code,
                'exception'    => get_class($e),
            ]);

            return $log;
        }
    }
}
