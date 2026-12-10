@extends('layouts.home')

@section('title', 'Booking Status - The Emerald Sovereign')

@section('content')
<div class="flex-grow container mx-auto px-6 py-16 max-w-5xl">
    <!-- Header Section -->
    <header class="mb-12 text-center">
        <h1 class="font-headline text-4xl font-extrabold tracking-tight text-primary mb-3">Booking Status</h1>
        <p class="text-on-surface-variant max-w-xl mx-auto">Track your upcoming stay at The Emerald Sovereign. Follow the instructions to finalize or view your reservation details.</p>
    </header>
    
    <!-- Main Booking Card -->
    @if(!isset($booking))
    {{-- No booking code provided — show a lookup form --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-[0_20px_40px_rgba(8,39,23,0.04)] p-6 sm:p-10 md:p-16 text-center max-w-2xl mx-auto">
        <div class="w-20 h-20 bg-surface-container rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="material-symbols-outlined text-[40px] text-primary">receipt_long</span>
        </div>
        <h2 class="font-headline text-2xl font-extrabold text-primary mb-3">Track Your Reservation</h2>
        <p class="text-on-surface-variant mb-8 text-sm sm:text-base">Enter your booking code to check the status of your reservation.</p>
        <div class="flex flex-col sm:flex-row gap-3 max-w-sm mx-auto">
            <input type="text" id="booking-code-input" placeholder="e.g. ESH-ABC1234"
                class="w-full flex-1 bg-surface-container border-none rounded-xl px-5 py-3 text-sm font-medium focus:ring-2 focus:ring-primary/20 focus:outline-none"
                required/>
            <button onclick="searchBooking()" class="w-full sm:w-auto shrink-0 bg-primary text-on-primary px-6 py-3 rounded-xl font-bold text-sm hover:opacity-90 transition-opacity">
                Search
            </button>
        </div>
        <script>
            function searchBooking() {
                const code = document.getElementById('booking-code-input').value.trim();
                if (code) window.location.href = '/booking/status/' + encodeURIComponent(code);
            }
            document.getElementById('booking-code-input').addEventListener('keydown', function(e) {
                if (e.key === 'Enter') searchBooking();
            });
        </script>
    </div>
    @else
    @php
        $latestCancellation = $booking->cancellations()->latest()->first();
        $latestRefund = $booking->refunds()->latest()->first();
        $isCancelled = $booking->isCancelled() || ($latestCancellation && in_array($latestCancellation->status, ['pending', 'success', 'submitted', 'approved']));
        $isCancellationSuccess = $latestCancellation && in_array($latestCancellation->status, ['success', 'approved']);
        $isRefundDone = ($latestRefund && $latestRefund->status === 'success') || $isCancellationSuccess;
        $isRefundSubmitted = ($latestRefund && in_array($latestRefund->status, ['submitted', 'processing', 'pending'])) && !$isRefundDone;
        
        // Menentukan step dan progres dinamis
        if ($isRefundDone || ($isCancelled && (!$latestRefund || $isCancellationSuccess))) {
            $progressPercent = 100;
        } elseif ($isRefundSubmitted || ($latestCancellation && in_array($latestCancellation->status, ['pending', 'submitted']))) {
            $progressPercent = 65;
        } elseif ($booking->isCheckedOut()) {
            $progressPercent = 100;
        } elseif ($booking->isCheckedIn()) {
            $progressPercent = 65;
        } elseif ($booking->isConfirmed()) {
            $progressPercent = 35;
        } else {
            $progressPercent = 10;
        }
    @endphp

    <div class="bg-surface-container-lowest rounded-xl shadow-[0_20px_40px_rgba(8,39,23,0.04)] overflow-hidden">
        @if($booking->isExpired())
        <div class="p-8 md:p-16 text-center bg-error-container/10">
            <div class="w-24 h-24 bg-error text-surface rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl shadow-error/20">
                <span class="material-symbols-outlined text-[48px]">cancel</span>
            </div>
            <h2 class="font-headline text-3xl font-extrabold text-error mb-4">Booking Expired</h2>
            <p class="text-on-surface-variant max-w-lg mx-auto mb-10 text-lg">Batas waktu pembayaran reservasi Anda telah kedaluwarsa.</p>
            <a href="/rooms" class="bg-primary text-on-primary px-8 py-4 rounded-xl font-bold uppercase tracking-widest hover:opacity-90 transition-opacity shadow-lg">Book Again</a>
        </div>
        @else 
        <!-- Card Header: Status & Info -->
        <div class="p-5 sm:p-8 md:p-10 border-b border-outline-variant/15 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-5 w-full md:w-auto">
                <div class="w-16 h-16 rounded-lg overflow-hidden bg-surface-container flex-shrink-0">
                    <img class="w-full h-full object-cover" src="{{ $booking->room->roomType->image_url ?? $booking->room->image_url ?? '/images/the-emerald-sovereign-riverside-villa.jpg' }}"/>
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 sm:gap-3 mb-2">
                        <h2 class="font-headline text-lg sm:text-xl font-bold">{{ $booking->room->roomType->name ?? $booking->room->name ?? 'Room' }}</h2>
                        @if($isRefundDone)
                            <span class="inline-flex items-center rounded-full bg-secondary-container px-3 py-1 text-xs font-bold tracking-wider uppercase text-on-secondary-container">
                                Refund Selesai
                            </span>
                        @elseif($isRefundSubmitted)
                            <span class="inline-flex items-center rounded-full bg-amber-100 text-amber-800 px-3 py-1 text-xs font-bold tracking-wider uppercase">
                                Proses Refund
                            </span>
                        @elseif($isCancelled)
                            <span class="inline-flex items-center rounded-full bg-error-container text-error px-3 py-1 text-xs font-bold tracking-wider uppercase">
                                Booking Cancelled
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-secondary-container px-3 py-1 text-xs font-bold tracking-wider uppercase text-on-secondary-container">
                                {{ str_replace('_', ' ', $booking->status) }}
                            </span>
                        @endif
                    </div>
                    <p class="text-on-surface-variant text-xs sm:text-sm font-medium leading-relaxed">
                        Reservation #{{ $booking->booking_code }} • Room {{ $booking->room->room_number ?? '-' }} • 
                        {{ \Carbon\Carbon::parse($booking->check_in)->format('M d') }} - {{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap sm:flex-nowrap gap-3 w-full md:w-auto">
                <a href="{{ route('booking.invoice', $booking->booking_code) }}" target="_blank" class="flex-1 sm:flex-initial justify-center inline-flex items-center gap-2 px-4 py-2.5 sm:py-2 border border-outline-variant/30 text-primary text-xs sm:text-sm font-bold uppercase tracking-wider rounded-md hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    Invoice
                </a>
                @if($booking->isPaid())
                <a href="{{ route('booking.receipt', $booking->booking_code) }}" target="_blank" class="flex-1 sm:flex-initial justify-center inline-flex items-center gap-2 px-4 py-2.5 sm:py-2 border border-outline-variant/30 text-primary text-xs sm:text-sm font-bold uppercase tracking-wider rounded-md hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                    Receipt
                </a>
                @else
                <button class="flex-1 sm:flex-initial justify-center inline-flex items-center gap-2 px-4 py-2.5 sm:py-2 border border-outline-variant/30 text-primary text-xs sm:text-sm font-bold uppercase tracking-wider rounded-md opacity-50 cursor-not-allowed" title="Available after payment confirmation">
                    <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                    Receipt
                </button>
                @endif
            </div>
        </div>
        
        <!-- Step Indicator / Progress Bar Responsive -->
        <div class="px-5 sm:px-6 md:px-10 py-6 sm:py-10 bg-surface-container-low">
            <div class="relative max-w-4xl mx-auto">
                <!-- Baris Garis Background -->
                <div class="absolute top-5 left-4 right-4 h-1.5 bg-outline-variant/30 rounded-full"></div>
                <!-- Baris Garis Progress Berjalan -->
                <div class="absolute top-5 left-4 h-1.5 {{ $isCancelled ? 'bg-primary' : 'bg-primary' }} rounded-full transition-all duration-1000" style="width: calc({{ $progressPercent }}% - 2rem)"></div>

                @if($isCancelled || $latestCancellation || $latestRefund)
                    {{-- Skenario Tracking Pembatalan & Refund --}}
                    <div class="relative flex justify-between">
                        <!-- Step 1: Booking Terdaftar -->
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center z-10 shadow-lg">
                                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            </div>
                            <span class="hidden sm:block mt-3 font-headline text-[11px] font-extrabold uppercase tracking-widest text-primary text-center">Terkonfirmasi</span>
                        </div>

                        <!-- Step 2: Pembatalan Diajukan -->
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center z-10 shadow-lg">
                                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">cancel</span>
                            </div>
                            <span class="hidden sm:block mt-3 font-headline text-[11px] font-extrabold uppercase tracking-widest text-primary text-center">Batal / Refund</span>
                        </div>

                        <!-- Step 3: Proses Refund / Otorisasi -->
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full {{ ($isRefundSubmitted || $isRefundDone || $progressPercent >= 65) ? 'bg-primary text-on-primary' : 'bg-surface-container-highest border-2 border-outline-variant text-on-surface-variant' }} flex items-center justify-center z-10 shadow-lg">
                                <span class="material-symbols-outlined text-[20px]" {{ ($isRefundSubmitted || $isRefundDone) ? "style=\"font-variation-settings: 'FILL' 1;\"" : '' }}>hourglass_top</span>
                            </div>
                            <span class="hidden sm:block mt-3 font-headline text-[11px] font-extrabold uppercase tracking-widest {{ ($isRefundSubmitted || $isRefundDone || $progressPercent >= 65) ? 'text-primary' : 'text-on-surface-variant' }} text-center">Proses Refund</span>
                        </div>

                        <!-- Step 4: Transaksi Selesai -->
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full {{ $progressPercent == 100 ? 'bg-primary text-on-primary' : 'bg-surface-container-highest border-2 border-outline-variant text-on-surface-variant' }} flex items-center justify-center z-10 shadow-lg">
                                <span class="material-symbols-outlined text-[20px]" {{ $progressPercent == 100 ? "style=\"font-variation-settings: 'FILL' 1;\"" : '' }}>task_alt</span>
                            </div>
                            <span class="hidden sm:block mt-3 font-headline text-[11px] font-extrabold uppercase tracking-widest {{ $progressPercent == 100 ? 'text-primary' : 'text-on-surface-variant' }} text-center">Transaksi Selesai</span>
                        </div>
                    </div>
                @else
                    {{-- Skenario Normal Menginap --}}
                    <div class="relative flex justify-between">
                        <!-- Step 1: Pending -->
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center z-10 shadow-lg">
                                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            </div>
                            <span class="hidden sm:block mt-3 font-headline text-[11px] font-extrabold uppercase tracking-widest text-primary text-center">Pending</span>
                        </div>

                        <!-- Step 2: Confirmed -->
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full {{ $booking->isPaid() ? 'bg-primary text-on-primary' : 'bg-surface-container-highest border-2 border-outline-variant text-on-surface-variant' }} flex items-center justify-center z-10 shadow-lg">
                                <span class="material-symbols-outlined text-[20px]" {{ $booking->isPaid() ? "style=\"font-variation-settings: 'FILL' 1;\"" : '' }}>payments</span>
                            </div>
                            <span class="hidden sm:block mt-3 font-headline text-[11px] font-extrabold uppercase tracking-widest {{ $booking->isPaid() ? 'text-primary' : 'text-on-surface-variant' }} text-center">Confirmed</span>
                        </div>

                        <!-- Step 3: Checked-In -->
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full {{ in_array($booking->status, ['checked_in', 'checked_out']) ? 'bg-primary text-on-primary' : 'bg-surface-container-highest border-2 border-outline-variant text-on-surface-variant' }} flex items-center justify-center z-10">
                                <span class="material-symbols-outlined text-[20px]" {{ in_array($booking->status, ['checked_in', 'checked_out']) ? "style=\"font-variation-settings: 'FILL' 1;\"" : '' }}>key</span>
                            </div>
                            <span class="hidden sm:block mt-3 font-headline text-[11px] font-extrabold uppercase tracking-widest {{ in_array($booking->status, ['checked_in', 'checked_out']) ? 'text-primary' : 'text-on-surface-variant' }} text-center">Checked-In</span>
                        </div>

                        <!-- Step 4: Checked-Out -->
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full {{ $booking->isCheckedOut() ? 'bg-primary text-on-primary' : 'bg-surface-container-highest border-2 border-outline-variant text-on-surface-variant' }} flex items-center justify-center z-10 shadow-lg">
                                <span class="material-symbols-outlined text-[20px]" {{ $booking->isCheckedOut() ? "style=\"font-variation-settings: 'FILL' 1;\"" : '' }}>luggage</span>
                            </div>
                            <span class="hidden sm:block mt-3 font-headline text-[11px] font-extrabold uppercase tracking-widest {{ $booking->isCheckedOut() ? 'text-primary' : 'text-on-surface-variant' }} text-center">Checked-Out</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Payment & Details -->
        <div class="p-5 sm:p-8 md:p-10 grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
            <div class="space-y-6 min-w-0">
                <h3 class="font-headline text-lg font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-tertiary-fixed-dim">receipt</span>
                    Detail Pemesanan
                </h3>
                <div class="bg-surface-container-high/50 p-4 sm:p-6 rounded-xl space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2 sm:gap-y-3 text-sm">
                        <span class="text-on-surface-variant">Kode Booking:</span>
                        <span class="font-bold text-primary break-all">{{ $booking->booking_code }}</span>
                        <span class="text-on-surface-variant">Nama Tamu:</span>
                        <span class="font-semibold break-words">{{ $booking->guest_name }}</span>
                        <span class="text-on-surface-variant">Email Tamu:</span>
                        <span class="font-semibold break-all">{{ $booking->guest_email }}</span>
                        <span class="text-on-surface-variant">Check-In:</span>
                        <span class="font-semibold">{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</span>
                        <span class="text-on-surface-variant">Check-Out:</span>
                        <span class="font-semibold">{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</span>
                        <span class="text-on-surface-variant">Total Tagihan:</span>
                        <span class="font-bold text-primary text-base">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if($booking->isPendingPayment() && $booking->expires_at)
                <div class="bg-[#fff3cd] border border-[#ffc107]/30 rounded-xl p-4 text-center">
                    <p class="text-sm font-semibold text-[#856404] flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-base">timer</span>
                        Batas waktu pembayaran: <span id="countdown" class="font-bold text-[#d63384]"></span>
                    </p>
                </div>
                <script>
                    (function() {
                        const expiresAt = new Date('{{ $booking->expires_at->toISOString() }}').getTime();
                        const el = document.getElementById('countdown');
                        function update() {
                            const now = Date.now();
                            const diff = expiresAt - now;
                            if (diff <= 0) {
                                el.textContent = 'EXPIRED';
                                setTimeout(() => location.reload(), 1500);
                                return;
                            }
                            const h = Math.floor(diff / 3600000);
                            const m = Math.floor((diff % 3600000) / 60000);
                            const s = Math.floor((diff % 60000) / 1000);
                            el.textContent = h + 'j ' + m + 'm ' + s + 's';
                            requestAnimationFrame(update);
                        }
                        update();
                    })();
                </script>
                @endif
            </div>
            
            <!-- Midtrans Snap Embed Container / Status Area -->
            <div class="space-y-6">
                <h3 class="font-headline text-lg font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">credit_card</span>
                    Pembayaran Online (Midtrans)
                </h3>

                @if($booking->isCancelled() || ($latestCancellation && in_array($latestCancellation->status, ['pending', 'success', 'submitted', 'approved'])))
                <div class="border-2 border-primary/30 rounded-xl p-8 text-center bg-primary/5 transition-all">
                    <div class="w-14 h-14 {{ $isRefundDone ? 'bg-primary' : 'bg-primary/90' }} text-on-primary rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-primary/20">
                        <span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">
                            {{ $isRefundDone ? 'verified' : ($isRefundSubmitted ? 'pending_actions' : 'event_busy') }}
                        </span>
                    </div>
                    @if($isRefundDone)
                        <p class="text-lg font-bold mb-1 text-primary">Refund Selesai Dicairkan</p>
                        <p class="text-xs text-on-surface-variant mb-4">Pengembalian dana sebesar <strong>Rp {{ number_format($latestRefund->amount ?? 0, 0, ',', '.') }}</strong> telah berhasil ditransfer oleh tim finance ke rekening Anda.</p>
                    @elseif($isRefundSubmitted)
                        <p class="text-lg font-bold mb-1 text-primary">Pengajuan Refund Sedang Diproses</p>
                        <p class="text-xs text-on-surface-variant mb-4">Pengajuan pembatalan & pengembalian dana 90% (Rp {{ number_format($latestRefund->amount ?? 0, 0, ',', '.') }}) telah tercatat dan sedang diotorisasi oleh tim finance (1-3 hari kerja).</p>
                    @else
                        <p class="text-lg font-bold mb-1 text-primary">Reservasi Telah Dibatalkan</p>
                        <p class="text-xs text-on-surface-variant mb-4">Reservasi Anda telah dibatalkan sesuai dengan ketentuan hotel.</p>
                    @endif
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('booking.invoice', $booking->booking_code) }}" class="bg-surface-container border border-outline-variant/30 px-5 py-2.5 rounded-xl text-xs font-bold hover:bg-surface-container-high transition-colors">
                            Lihat Invoice
                        </a>
                        <a href="/rooms" class="bg-primary text-on-primary px-5 py-2.5 rounded-xl text-xs font-bold hover:opacity-90 transition-opacity">
                            Pesan Ulang
                        </a>
                    </div>
                </div>
                @elseif($booking->isPendingPayment())
                    @if(!empty($snapToken))
                    <!-- Snap Embed Box -->
                    <div id="snap-container" class="w-full min-h-[460px] bg-surface rounded-xl border border-outline-variant/30 overflow-hidden relative shadow-inner">
                        <div id="snap-loading" class="flex flex-col items-center justify-center p-12 text-center text-on-surface-variant min-h-[400px]">
                            <span class="material-symbols-outlined animate-spin text-3xl mb-2 text-primary">progress_activity</span>
                            <p class="text-sm">Memuat pilihan metode pembayaran...</p>
                        </div>
                    </div>

                    <!-- Tombol Ganti Metode Pembayaran -->
                    <div class="mt-3 text-center">
                        <p class="text-xs text-on-surface-variant mb-2">Ingin mengganti metode pembayaran?</p>
                        <form action="{{ route('booking.reset_payment', $booking->booking_code) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-primary hover:underline flex items-center gap-1 mx-auto">
                                <span class="material-symbols-outlined text-sm">refresh</span>
                                Buat Sesi Pembayaran Baru
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="bg-error-container/20 border border-error/30 text-error p-6 rounded-xl text-center">
                        <span class="material-symbols-outlined text-3xl mb-2">error</span>
                        <p class="font-semibold text-sm">Gagal menginisialisasi pembayaran Midtrans.</p>
                        <p class="text-xs text-on-surface-variant mt-1">Pastikan kredensial Midtrans Server Key dan Client Key sudah diisi di file .env</p>
                    </div>
                    @endif
                @elseif($booking->isConfirmed())
                <div class="border-2 border-primary/30 rounded-xl p-8 text-center bg-primary/5 transition-all">
                    <div class="w-14 h-14 bg-primary text-on-primary rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-primary/20">
                        <span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">hotel</span>
                    </div>
                    <p class="text-lg font-bold mb-1 text-primary">Booking Confirmed!</p>
                    <p class="text-xs text-on-surface-variant mb-6">Pembayaran Anda terverifikasi oleh Midtrans. Kami menantikan kehadiran Anda di The Emerald Sovereign.</p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <a href="{{ route('booking.invoice', $booking->booking_code) }}" class="bg-surface-container border border-outline-variant/30 px-5 py-2.5 rounded-xl text-xs font-bold hover:bg-surface-container-high transition-colors">
                            Lihat Invoice
                        </a>
                        <a href="{{ route('booking.receipt', $booking->booking_code) }}" class="bg-primary text-on-primary px-5 py-2.5 rounded-xl text-xs font-bold hover:opacity-90 transition-opacity">
                            Cetak Receipt
                        </a>
                    </div>

                    <!-- Action Buttons: Reschedule & Cancellation -->
                    @php
                        $hasCancellation = $booking->cancellations()->whereIn('status', ['pending', 'success', 'submitted', 'approved'])->first();
                        $hasReschedule = $booking->reschedules()->whereIn('status', ['completed', 'approved'])->first();
                        $today = \Carbon\Carbon::today();
                        $checkInDate = \Carbon\Carbon::parse($booking->check_in)->startOfDay();
                        $daysToArrival = $today->diffInDays($checkInDate, false);
                    @endphp

                    <div class="mt-6 pt-6 border-t border-outline-variant/20 flex flex-col sm:flex-row justify-center gap-3">
                        @if($hasCancellation)
                            <div class="p-3 bg-secondary-container/20 border border-secondary/40 text-on-secondary-container rounded-xl text-xs flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-[18px] text-secondary">pending_actions</span>
                                <span>Pengajuan Pembatalan (Status: <strong>{{ ucfirst($hasCancellation->status) }}</strong>)</span>
                            </div>
                        @else
                            <a href="{{ route('booking.cancellation.show', $booking->booking_code) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-error/30 text-error hover:bg-error-container/20 transition-colors text-xs font-bold">
                                <span class="material-symbols-outlined text-[16px]">cancel</span>
                                Ajukan Pembatalan & Refund
                            </a>
                        @endif

                        @if(!$hasCancellation)
                            @if($hasReschedule)
                                <div class="p-3 bg-surface-container-high rounded-xl text-xs text-on-surface-variant flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]">event_available</span>
                                    <span>Jadwal telah di-reschedule (1x limit)</span>
                                </div>
                            @elseif($daysToArrival >= 5)
                                <a href="{{ route('booking.reschedule.show', $booking->booking_code) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-primary/30 text-primary hover:bg-primary/5 transition-colors text-xs font-bold">
                                    <span class="material-symbols-outlined text-[16px]">event_repeat</span>
                                    Ubah Jadwal (Reschedule)
                                </a>
                            @else
                                <span class="p-2.5 text-xs text-on-surface-variant/70 italic flex items-center justify-center gap-1">
                                    <span class="material-symbols-outlined text-[15px]">info</span>
                                    Reschedule ditutup (&lt; H-5)
                                </span>
                            @endif
                        @endif
                    </div>
                </div>
                @elseif($booking->isCheckedIn())
                <div class="border-2 border-primary/30 rounded-xl p-8 text-center bg-primary/5 transition-all">
                    <div class="w-14 h-14 bg-primary text-on-primary rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-primary/20">
                        <span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">key</span>
                    </div>
                    <p class="text-lg font-bold mb-1 text-primary">Guest Checked In</p>
                    <p class="text-xs text-on-surface-variant mb-6">Selamat menikmati masa menginap Anda di The Emerald Sovereign.</p>
                </div>
                @elseif($booking->isCheckedOut())
                <div class="border-2 border-primary/30 rounded-xl p-8 text-center bg-primary/5 transition-all">
                    <div class="w-14 h-14 bg-primary rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-primary/20">
                        <span class="material-symbols-outlined text-on-primary" style="font-variation-settings: 'FILL' 1;">luggage</span>
                    </div>
                    <p class="text-sm font-bold mb-1 text-primary">Stay Completed — Checked Out</p>
                    <p class="text-xs text-on-surface-variant mb-6">Terima kasih telah menginap di The Emerald Sovereign. Kami nantikan kedatangan Anda kembali!</p>
                    <a href="/rooms" class="inline-block bg-primary text-on-primary px-6 py-2 rounded-md text-xs font-bold uppercase tracking-widest hover:opacity-90 transition-opacity">
                        Book Again
                    </a>
                </div>
                @endif
            </div>
        </div>
        
        <div class="px-8 py-6 bg-surface-container-highest/20 flex justify-end">
            <p class="text-xs text-on-surface-variant italic">Need help? Contact our Concierge Desk at The Emerald Sovereign</p>
        </div>
        @endif
    </div>
@endif
</div>

@if(isset($booking) && $booking->isPendingPayment() && !empty($snapToken))
    <!-- Midtrans Snap JS SDK -->
    <script 
        src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" 
        data-client-key="{{ config('midtrans.client_key') }}">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const snapContainer = document.getElementById('snap-container');
            const snapLoading = document.getElementById('snap-loading');
            const bookingCode = '{{ $booking->booking_code }}';
            const snapToken = '{{ $snapToken }}';

            if (window.snap && snapToken) {
                window.snap.embed(snapToken, {
                    embedId: 'snap-container',
                    onSuccess: function (result) {
                        console.log('Payment success:', result);
                        location.reload();
                    },
                    onPending: function (result) {
                        console.log('Payment pending:', result);
                        startSmartPolling();
                    },
                    onError: function (result) {
                        console.error('Payment error:', result);
                        alert('Pembayaran gagal atau dibatalkan. Silakan coba kembali.');
                    },
                    onClose: function () {
                        console.log('Customer closed payment embed/modal');
                    }
                });

                setTimeout(() => {
                    if (snapLoading) snapLoading.style.display = 'none';
                }, 1200);
            }

            // Real-time Status Checker
            const intervals = [3000, 5000, 8000, 12000, 20000];
            let step = 0;
            let pollingActive = true;
            let timerId = null;

            function checkStatus() {
                if (!pollingActive) return;

                fetch(`/booking/check-status/${bookingCode}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.is_paid || data.is_expired) {
                            pollingActive = false;
                            clearTimeout(timerId);
                            location.reload();
                        } else if (!data.has_snap_token) {
                            pollingActive = false;
                            clearTimeout(timerId);
                            location.reload();
                        } else {
                            const nextInterval = intervals[step] || 20000;
                            if (step < intervals.length - 1) step++;
                            timerId = setTimeout(checkStatus, nextInterval);
                        }
                    })
                    .catch(err => {
                        console.error('Status check error:', err);
                        timerId = setTimeout(checkStatus, 15000);
                    });
            }

            function startSmartPolling() {
                if (!timerId) {
                    timerId = setTimeout(checkStatus, 3000);
                }
            }

            startSmartPolling();
        });
    </script>
@endif
@endsection
