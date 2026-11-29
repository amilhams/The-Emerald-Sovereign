<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\Reschedule;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RescheduleRequestedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking,
        public Reschedule $reschedule
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Pengajuan Perubahan Jadwal Diterima #{$this->booking->booking_code} - The Emerald Sovereign Hotel",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reschedule_requested',
        );
    }
}
