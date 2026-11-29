@extends('emails.layout')

@section('content')
    <div class="greeting">Yth. Bapak/Ibu {{ $booking->guest_name }},</div>
    
    <p class="intro-text">
        Mohon maaf, pengajuan pembatalan untuk reservasi <strong>#{{ $booking->booking_code }}</strong> tidak dapat disetujui setelah melalui evaluasi sesuai syarat dan ketentuan kebijakan hotel.
    </p>

    <!-- Detail Penolakan -->
    <div class="card-box">
        <div class="card-box-title">Informasi Keputusan Pembatalan</div>
        
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td class="info-label" style="padding: 6px 0;">Kode Booking</td>
                <td class="info-value" style="padding: 6px 0; color: #082717;"><strong>{{ $booking->booking_code }}</strong></td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Status Pengajuan</td>
                <td class="info-value" style="padding: 6px 0;">
                    <span class="badge badge-danger">Pengajuan Ditolak (Rejected)</span>
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Alasan Penolakan</td>
                <td class="info-value" style="padding: 6px 0; color: #b91c1c;"><strong>{{ $cancellation->decision_reason ?? 'Tidak memenuhi kriteria kebijakan pembatalan (H-2 sebelum check-in).' }}</strong></td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Status Reservasi Saat Ini</td>
                <td class="info-value" style="padding: 6px 0;">
                    <span class="badge badge-success">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span>
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Jadwal Menginap Tetap</td>
                <td class="info-value" style="padding: 6px 0;">{{ \Carbon\Carbon::parse($booking->check_in)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($booking->check_out)->translatedFormat('d M Y') }}</td>
            </tr>
        </table>
    </div>

    <div class="card-box" style="background-color: #fef2f2; border-color: #fecaca;">
        <p style="font-size: 13px; color: #991b1b; line-height: 1.5; margin: 0;">
            Kamar Anda tetap kami sediakan sesuai jadwal pemesanan semula. Apabila Anda memerlukan bantuan atau memiliki pertanyaan lebih lanjut, silakan hubungi tim Customer Service kami.
        </p>
    </div>

    <!-- CTA Button -->
    <div class="btn-container">
        <a href="{{ route('booking.status', ['code' => $booking->booking_code]) }}" class="btn-primary" target="_blank">
            Lihat Tiket &amp; Status Reservasi
        </a>
    </div>
@endsection
