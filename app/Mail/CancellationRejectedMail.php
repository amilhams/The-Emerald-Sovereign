<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\Cancellation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CancellationRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking,
        public Cancellation $cancellation
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Pemberitahuan Pengajuan Pembatalan #{$this->booking->booking_code} - The Emerald Sovereign Hotel",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.cancellation_rejected',
        );
    }
}
