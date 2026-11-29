@extends('emails.layout')

@section('content')
    <div class="greeting">Yth. Bapak/Ibu {{ $booking->guest_name }},</div>
    
    <p class="intro-text">
        Terima kasih telah memilih <strong>The Emerald Sovereign Hotel</strong>. Reservasi Anda telah berhasil kami terima dan saat ini sedang menunggu penyelesaian pembayaran.
    </p>

    <!-- Ringkasan Reservasi -->
    <div class="card-box">
        <div class="card-box-title">Detail Reservasi</div>
        
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td class="info-label" style="padding: 6px 0;">Kode Booking</td>
                <td class="info-value" style="padding: 6px 0; color: #082717; font-size: 15px; letter-spacing: 1px;"><strong>{{ $booking->booking_code }}</strong></td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Tipe Kamar</td>
                <td class="info-value" style="padding: 6px 0;">{{ $booking->room->roomType->name ?? $booking->room->room_type ?? 'Luxury Suite' }} (No. {{ $booking->room->room_number ?? '-' }})</td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Check-in</td>
                <td class="info-value" style="padding: 6px 0;">{{ \Carbon\Carbon::parse($booking->check_in)->translatedFormat('l, d F Y') }} (Mulai 14:00 WIB)</td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Check-out</td>
                <td class="info-value" style="padding: 6px 0;">{{ \Carbon\Carbon::parse($booking->check_out)->translatedFormat('l, d F Y') }} (Maks. 12:00 WIB)</td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Durasi Menginap</td>
                <td class="info-value" style="padding: 6px 0;">{{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) }} Malam</td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Status Reservasi</td>
                <td class="info-value" style="padding: 6px 0;">
                    <span class="badge badge-warning">Menunggu Pembayaran</span>
                </td>
            </tr>
            <tr class="total-row">
                <td class="info-label" style="padding: 10px 0 0 0; font-weight: 700; color: #082717;">Total Tagihan</td>
                <td class="info-value total-amount" style="padding: 10px 0 0 0;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <!-- Instruksi Pembayaran -->
    <div class="card-box" style="background-color: #fffbeb; border-color: #fde68a;">
        <div class="card-box-title" style="color: #92400e; border-color: #fde68a;">Instruksi Pembayaran</div>
        <p style="font-size: 13px; color: #78350f; line-height: 1.5; margin: 0 0 10px 0;">
            Silakan selesaikan pembayaran sebelum batas waktu berakhir pada <strong>{{ $booking->expires_at ? \Carbon\Carbon::parse($booking->expires_at)->translatedFormat('d F Y, H:i') . ' WIB' : '24 Jam ke depan' }}</strong> agar kamar Anda tetap terjamin.
        </p>
        <p style="font-size: 13px; color: #78350f; line-height: 1.5; margin: 0;">
            Metode pembayaran yang didukung meliputi Virtual Account (BCA, Mandiri, BNI, BRI), Kartu Kredit, QRIS, dan E-Wallet resmi melalui payment gateway terenkripsi Midtrans.
        </p>
    </div>

    <!-- CTA Button -->
    <div class="btn-container">
        <a href="{{ route('booking.status', ['code' => $booking->booking_code]) }}" class="btn-primary" target="_blank">
            Lihat Status &amp; Bayar Sekarang
        </a>
    </div>

    <p style="font-size: 12px; color: #64748b; text-align: center; margin: 0;">
        Jika tombol di atas tidak dapat diklik, salin dan buka tautan berikut pada browser Anda:<br>
        <a href="{{ route('booking.status', ['code' => $booking->booking_code]) }}" style="color: #082717; word-break: break-all;">
            {{ route('booking.status', ['code' => $booking->booking_code]) }}
        </a>
    </p>
@endsection
