@extends('emails.layout')

@section('content')
    <div class="greeting">Yth. Bapak/Ibu {{ $booking->guest_name }},</div>
    
    <p class="intro-text">
        Kabar baik! Permohonan perubahan jadwal (reschedule) untuk kode booking <strong>#{{ $booking->booking_code }}</strong> telah <strong>berhasil disetujui dan diperbarui</strong> di sistem reservasi The Emerald Sovereign Hotel.
    </p>

    <!-- Rincian Jadwal Baru -->
    <div class="card-box">
        <div class="card-box-title">Jadwal Menginap yang Baru</div>
        
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td class="info-label" style="padding: 6px 0;">Kode Booking</td>
                <td class="info-value" style="padding: 6px 0; color: #082717;"><strong>{{ $booking->booking_code }}</strong></td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Status Reschedule</td>
                <td class="info-value" style="padding: 6px 0;">
                    <span class="badge badge-success">Disetujui (Approved)</span>
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Jadwal Sebelumnya</td>
                <td class="info-value" style="padding: 6px 0; text-decoration: line-through; color: #94a3b8;">
                    {{ \Carbon\Carbon::parse($reschedule->old_check_in)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($reschedule->old_check_out)->translatedFormat('d M Y') }}
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Jadwal Terbaru (Resmi)</td>
                <td class="info-value" style="padding: 6px 0; color: #082717; font-size: 14px;">
                    <strong>{{ \Carbon\Carbon::parse($reschedule->new_check_in)->translatedFormat('l, d F Y') }}</strong><br>
                    s/d <strong>{{ \Carbon\Carbon::parse($reschedule->new_check_out)->translatedFormat('l, d F Y') }}</strong>
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Kamar</td>
                <td class="info-value" style="padding: 6px 0;">{{ $booking->room->roomType->name ?? $booking->room->room_type ?? 'Luxury Suite' }} (Unit {{ $booking->room->room_number ?? '-' }})</td>
            </tr>
            <tr class="total-row">
                <td class="info-label" style="padding: 10px 0 0 0; font-weight: 700; color: #082717;">Biaya Perubahan Jadwal</td>
                <td class="info-value total-amount" style="padding: 10px 0 0 0; color: #166534;">
                    Rp 0 (Bebas Biaya)
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Total Biaya Reservasi</td>
                <td class="info-value" style="padding: 6px 0; font-weight: 700;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="card-box" style="background-color: #f0fdf4; border-color: #bbf7d0;">
        <p style="font-size: 13px; color: #14532d; line-height: 1.5; margin: 0;">
            Kamar Anda telah diamankan untuk tanggal baru tersebut. Harap simpan email ini atau kode booking Anda untuk ditunjukkan saat proses check-in.
        </p>
    </div>

    <!-- CTA Button -->
    <div class="btn-container">
        <a href="{{ route('booking.status', ['code' => $booking->booking_code]) }}" class="btn-primary" target="_blank">
            Lihat Tiket Reservasi Terbaru
        </a>
    </div>
@endsection
