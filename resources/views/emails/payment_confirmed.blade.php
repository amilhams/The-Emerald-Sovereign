@extends('emails.layout')

@section('content')
    <div class="greeting">Yth. Bapak/Ibu {{ $booking->guest_name }},</div>
    
    <p class="intro-text">
        Kabar gembira! Pembayaran untuk reservasi Anda telah <strong>berhasil diverifikasi</strong> oleh sistem kami. Kamar Anda kini telah resmi terkonfirmasi di The Emerald Sovereign Hotel.
    </p>

    <!-- Ringkasan Konfirmasi Pembayaran -->
    <div class="card-box">
        <div class="card-box-title">Rincian Pembayaran &amp; Reservasi</div>
        
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td class="info-label" style="padding: 6px 0;">Kode Booking</td>
                <td class="info-value" style="padding: 6px 0; color: #082717; font-size: 15px; letter-spacing: 1px;"><strong>{{ $booking->booking_code }}</strong></td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Status Pembayaran</td>
                <td class="info-value" style="padding: 6px 0;">
                    <span class="badge badge-success">Lunas (Paid)</span>
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Tipe Kamar</td>
                <td class="info-value" style="padding: 6px 0;">{{ $booking->room->roomType->name ?? $booking->room->room_type ?? 'Luxury Suite' }} (Unit {{ $booking->room->room_number ?? '-' }})</td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Check-in</td>
                <td class="info-value" style="padding: 6px 0;">{{ \Carbon\Carbon::parse($booking->check_in)->translatedFormat('l, d F Y') }}</td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Check-out</td>
                <td class="info-value" style="padding: 6px 0;">{{ \Carbon\Carbon::parse($booking->check_out)->translatedFormat('l, d F Y') }}</td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Metode Pembayaran</td>
                <td class="info-value" style="padding: 6px 0; text-transform: capitalize;">{{ $payment->payment_type ?? 'Midtrans Payment Gateway' }}</td>
            </tr>
            <tr class="total-row">
                <td class="info-label" style="padding: 10px 0 0 0; font-weight: 700; color: #082717;">Total Dibayar</td>
                <td class="info-value total-amount" style="padding: 10px 0 0 0;">Rp {{ number_format($payment->gross_amount ?? $booking->total_price, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <!-- Informasi Invoice & Dokumen -->
    <div class="card-box" style="background-color: #f0fdf4; border-color: #bbf7d0;">
        <div class="card-box-title" style="color: #166534; border-color: #bbf7d0;">Dokumen &amp; Bukti Transaksi</div>
        <p style="font-size: 13px; color: #14532d; line-height: 1.5; margin: 0 0 10px 0;">
            Kuitansi dan invoice resmi Anda dapat diunduh atau dicetak kapan saja melalui tautan di bawah ini. Harap tunjukkan kode booking atau kartu identitas resmi pada saat proses check-in di meja resepsionis kami.
        </p>
        <p style="font-size: 13px; margin: 0;">
            <a href="{{ route('booking.receipt', ['code' => $booking->booking_code]) }}" style="color: #166534; font-weight: 700; text-decoration: underline;">
                Unduh Kuitansi Resmi (.Receipt)
            </a>
            &nbsp;|&nbsp;
            <a href="{{ route('booking.invoice', ['code' => $booking->booking_code]) }}" style="color: #166534; font-weight: 700; text-decoration: underline;">
                Lihat Invoice (.Invoice)
            </a>
        </p>
    </div>

    <!-- CTA Button -->
    <div class="btn-container">
        <a href="{{ route('booking.status', ['code' => $booking->booking_code]) }}" class="btn-primary" target="_blank">
            Lihat Tiket &amp; Status Reservasi
        </a>
    </div>
@endsection
