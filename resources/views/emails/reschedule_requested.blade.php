@extends('emails.layout')

@section('content')
    <div class="greeting">Yth. Bapak/Ibu {{ $booking->guest_name }},</div>
    
    <p class="intro-text">
        Kami telah menerima permohonan perubahan jadwal menginap (reschedule) untuk kode booking <strong>#{{ $booking->booking_code }}</strong>. Permintaan Anda saat ini sedang dalam proses sistem.
    </p>

    <!-- Rincian Perubahan Jadwal -->
    <div class="card-box">
        <div class="card-box-title">Rincian Perubahan Jadwal</div>
        
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td class="info-label" style="padding: 6px 0;">Kode Booking</td>
                <td class="info-value" style="padding: 6px 0; color: #082717;"><strong>{{ $booking->booking_code }}</strong></td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Jadwal Semula</td>
                <td class="info-value" style="padding: 6px 0; text-decoration: line-through; color: #64748b;">
                    {{ \Carbon\Carbon::parse($reschedule->old_check_in)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($reschedule->old_check_out)->translatedFormat('d M Y') }}
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Jadwal yang Diajukan</td>
                <td class="info-value" style="padding: 6px 0; color: #082717; font-weight: 700;">
                    {{ \Carbon\Carbon::parse($reschedule->new_check_in)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($reschedule->new_check_out)->translatedFormat('d M Y') }}
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Status Reschedule</td>
                <td class="info-value" style="padding: 6px 0;">
                    <span class="badge badge-warning">Sedang Diproses</span>
                </td>
            </tr>
        </table>
    </div>

    <div class="card-box" style="background-color: #f8fafc; border-color: #cbd5e1;">
        <p style="font-size: 13px; color: #475569; line-height: 1.5; margin: 0;">
            Sistem kami sedang memverifikasi ketersediaan kamar dan melakukan sinkronisasi kalender reservasi. Kami akan segera mengirimkan konfirmasi hasil pembaruan jadwal Anda.
        </p>
    </div>

    <!-- CTA Button -->
    <div class="btn-container">
        <a href="{{ route('booking.status', ['code' => $booking->booking_code]) }}" class="btn-primary" target="_blank">
            Lihat Status Reservasi
        </a>
    </div>
@endsection
