@extends('emails.layout')

@section('content')
    <div class="greeting">Yth. Bapak/Ibu {{ $booking->guest_name }},</div>
    
    <p class="intro-text">
        Kami telah menerima permohonan pembatalan reservasi Anda untuk kode booking <strong>#{{ $booking->booking_code }}</strong>. Permohonan Anda saat ini sedang dalam proses review dan verifikasi oleh tim reservasi &amp; keuangan kami.
    </p>

    <!-- Detail Pengajuan -->
    <div class="card-box">
        <div class="card-box-title">Rincian Pengajuan Pembatalan</div>
        
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td class="info-label" style="padding: 6px 0;">Kode Booking</td>
                <td class="info-value" style="padding: 6px 0; color: #082717;"><strong>{{ $booking->booking_code }}</strong></td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Kamar</td>
                <td class="info-value" style="padding: 6px 0;">{{ $booking->room->roomType->name ?? $booking->room->room_type ?? 'Luxury Suite' }}</td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Tanggal Menginap</td>
                <td class="info-value" style="padding: 6px 0;">{{ \Carbon\Carbon::parse($booking->check_in)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($booking->check_out)->translatedFormat('d M Y') }}</td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Status Pengajuan</td>
                <td class="info-value" style="padding: 6px 0;">
                    <span class="badge badge-warning">Sedang Ditinjau (Submitted)</span>
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Alasan Pembatalan</td>
                <td class="info-value" style="padding: 6px 0; font-style: italic;">"{{ $cancellation->reason ?? 'Permintaan tamu' }}"</td>
            </tr>
            @if($refund)
            <tr class="total-row">
                <td class="info-label" style="padding: 10px 0 0 0; font-weight: 700; color: #082717;">Estimasi Pengembalian (Refund)</td>
                <td class="info-value total-amount" style="padding: 10px 0 0 0;">Rp {{ number_format($refund->amount, 0, ',', '.') }}</td>
            </tr>
            @endif
        </table>
    </div>

    <div class="card-box" style="background-color: #f8fafc; border-color: #cbd5e1;">
        <p style="font-size: 13px; color: #475569; line-height: 1.5; margin: 0;">
            Proses verifikasi pembatalan dan review refund membutuhkan waktu maksimal 1x24 jam kerja. Anda akan menerima pemberitahuan email otomatis segera setelah permohonan selesai diproses.
        </p>
    </div>

    <!-- CTA Button -->
    <div class="btn-container">
        <a href="{{ route('booking.status', ['code' => $booking->booking_code]) }}" class="btn-primary" target="_blank">
            Pantau Status Pengajuan
        </a>
    </div>
@endsection
