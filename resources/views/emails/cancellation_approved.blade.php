@extends('emails.layout')

@section('content')
    <div class="greeting">Yth. Bapak/Ibu {{ $booking->guest_name }},</div>
    
    <p class="intro-text">
        Permohonan pembatalan untuk reservasi dengan kode booking <strong>#{{ $booking->booking_code }}</strong> telah <strong>disetujui</strong> oleh pihak manajemen The Emerald Sovereign Hotel.
    </p>

    <!-- Detail Keputusan Pembatalan -->
    <div class="card-box">
        <div class="card-box-title">Konfirmasi Pembatalan &amp; Pengembalian Dana</div>
        
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td class="info-label" style="padding: 6px 0;">Kode Booking</td>
                <td class="info-value" style="padding: 6px 0; color: #082717;"><strong>{{ $booking->booking_code }}</strong></td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Status Reservasi</td>
                <td class="info-value" style="padding: 6px 0;">
                    <span class="badge badge-danger">Cancelled (Dibatalkan)</span>
                </td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Keterangan / Catatan Admin</td>
                <td class="info-value" style="padding: 6px 0;">{{ $cancellation->decision_reason ?? 'Disetujui oleh tim operasional hotel.' }}</td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Tanggal Persetujuan</td>
                <td class="info-value" style="padding: 6px 0;">{{ $cancellation->decided_at ? \Carbon\Carbon::parse($cancellation->decided_at)->translatedFormat('d F Y, H:i') : now()->translatedFormat('d F Y, H:i') }} WIB</td>
            </tr>
            @if($refund)
            <tr class="total-row">
                <td class="info-label" style="padding: 10px 0 0 0; font-weight: 700; color: #082717;">Nominal Refund Disetujui</td>
                <td class="info-value total-amount" style="padding: 10px 0 0 0; color: #166534;">Rp {{ number_format($refund->amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="info-label" style="padding: 6px 0;">Rekening / E-Wallet Tujuan</td>
                <td class="info-value" style="padding: 6px 0;">{{ strtoupper($refund->bank_name ?? $refund->refund_method) }} - {{ $refund->account_number }} (a.n {{ $refund->account_holder_name }})</td>
            </tr>
            @endif
        </table>
    </div>

    @if($refund)
    <div class="card-box" style="background-color: #f0fdf4; border-color: #bbf7d0;">
        <div class="card-box-title" style="color: #166534; border-color: #bbf7d0;">Ketentuan &amp; Estimasi Pencairan Refund</div>
        <p style="font-size: 13px; color: #14532d; line-height: 1.5; margin: 0;">
            Pencairan dana refund akan diproses oleh tim finance kami melalui transfer manual/sistem ke nomor rekening terdaftar dalam waktu 1&ndash;3 hari kerja. Bukti transfer akan diunggah ke rincian reservasi Anda.
        </p>
    </div>
    @endif

    <!-- CTA Button -->
    <div class="btn-container">
        <a href="{{ route('booking.status', ['code' => $booking->booking_code]) }}" class="btn-primary" target="_blank">
            Lihat Rincian Pembatalan
        </a>
    </div>
@endsection
