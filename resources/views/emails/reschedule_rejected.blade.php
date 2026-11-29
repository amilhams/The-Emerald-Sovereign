@extends('emails.layout')

@section('content')
    <div class="greeting">Yth. Bapak/Ibu {{ $booking->guest_name }},</div>
    
    <p class="intro-text">
        Mohon maaf, pengajuan perubahan jadwal menginap (reschedule) untuk kode booking <strong>#{{ $booking->booking_code }}</strong> tidak dapat disetujui.
    </p>

    <!-- Detail Penolakan Reschedule -->
    <div class="card-box">
        <div class="card-box-title">Informasi Keputusan Reschedule</div>
        
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td class="info-label" style="padding: 6px 0;">Kode Booking</td>
                <td class="info-value" style="padding: 6px 0; color: #082717;"><strong>{{ $booking->booking_code }}</strong></td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Status Reschedule</td>
                <td class="info-value" style="padding: 6px 0;">
                    <span class="badge badge-danger">Ditolak / Tidak Tersedia</span>
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Alasan Penolakan</td>
                <td class="info-value" style="padding: 6px 0; color: #b91c1c;">
                    <strong>{{ $reason ?? 'Kamar penuh pada tanggal yang diajukan atau pengajuan melewati batas ketentuan H-5.' }}</strong>
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Tanggal yang Diajukan</td>
                <td class="info-value" style="padding: 6px 0; text-decoration: line-through; color: #94a3b8;">
                    {{ \Carbon\Carbon::parse($reschedule->new_check_in)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($reschedule->new_check_out)->translatedFormat('d M Y') }}
                </td>
            </tr>
            <tr class="total-row">
                <td class="info-label" style="padding: 10px 0 0 0; font-weight: 700; color: #082717;">Jadwal Menginap Tetap</td>
                <td class="info-value total-amount" style="padding: 10px 0 0 0;">
                    {{ \Carbon\Carbon::parse($booking->check_in)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($booking->check_out)->translatedFormat('d M Y') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="card-box" style="background-color: #fef2f2; border-color: #fecaca;">
        <p style="font-size: 13px; color: #991b1b; line-height: 1.5; margin: 0;">
            Jadwal reservasi Anda tetap berlaku pada jadwal sebelumnya. Jika Anda ingin memilih tanggal alternatif lain, silakan ajukan kembali melalui tautan status booking Anda (selama masih memenuhi batas H-5 sebelum check-in).
        </p>
    </div>

    <!-- CTA Button -->
    <div class="btn-container">
        <a href="{{ route('booking.status', ['code' => $booking->booking_code]) }}" class="btn-primary" target="_blank">
            Lihat Status &amp; Ajukan Tanggal Lain
        </a>
    </div>
@endsection
