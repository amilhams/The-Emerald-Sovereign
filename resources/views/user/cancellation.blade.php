@extends('layouts.home')

@section('title', 'Pengajuan Pembatalan & Perhitungan Refund - The Emerald Sovereign')

@section('content')
<div class="flex-grow container mx-auto px-4 md:px-6 py-12 max-w-4xl">
    <!-- Header Section -->
    <header class="mb-10 text-left md:flex justify-between items-end border-b border-outline-variant/15 pb-6">
        <div>
            <h1 class="font-headline text-3xl md:text-4xl font-extrabold tracking-tight text-primary mb-2">
                Pengajuan Pembatalan & Perhitungan Refund
            </h1>
            <p class="text-on-surface-variant text-sm md:text-base max-w-2xl">
                Transparansi pengembalian dana anda, berdasarkan kebijakan garansi resmi, dan kepatuhan perbankan Indonesia.
            </p>
        </div>
        <div class="mt-4 md:mt-0 flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-xl border border-outline-variant/30 text-xs text-on-surface-variant font-medium">
            <span class="material-symbols-outlined text-primary text-[18px]">verified_user</span>
            <span>Kebijakan Otentikasi Terverifikasi</span>
        </div>
    </header>

    @if(session('error'))
        <div class="mb-6 p-4 bg-error-container text-on-error-container rounded-xl flex items-center gap-3 text-sm">
            <span class="material-symbols-outlined">error</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Stepper Progress Bar (Desain seragam dengan halaman Booking Status) -->
    <div class="px-6 md:px-10 py-8 bg-surface-container-low rounded-2xl border border-outline-variant/20 mb-10 overflow-hidden shadow-sm">
        <div class="relative max-w-3xl mx-auto">
            <!-- Baris Garis Background -->
            <div class="absolute top-5 left-4 right-4 h-1.5 bg-outline-variant/30 rounded-full"></div>
            <!-- Baris Garis Progress Berjalan (Tahap 1 selesai ke Tahap 2 aktif) -->
            <div class="absolute top-5 left-4 h-1.5 bg-primary rounded-full transition-all duration-700" style="width: calc(35% - 1rem)"></div>

            <div class="relative flex justify-between">
                <!-- Step 1: Validasi Kebijakan (Selesai) -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center z-10 shadow-lg">
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check</span>
                    </div>
                    <span class="mt-3 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Tahap 1 • Selesai</span>
                    <span class="font-headline text-[11px] md:text-xs font-extrabold text-primary">Validasi Kebijakan</span>
                </div>

                <!-- Step 2: Verifikasi Rekening (Aktif) -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-10 h-10 rounded-full bg-primary text-on-primary ring-4 ring-primary/20 flex items-center justify-center z-10 shadow-lg font-bold text-xs">
                        02
                    </div>
                    <span class="mt-3 text-[10px] font-bold uppercase tracking-wider text-primary">Tahap 2 • Aktif</span>
                    <span class="font-headline text-[11px] md:text-xs font-extrabold text-primary">Verifikasi Rekening</span>
                </div>

                <!-- Step 3: Review & Otorisasi -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-10 h-10 rounded-full bg-surface-container-highest border-2 border-outline-variant text-on-surface-variant flex items-center justify-center z-10 font-bold text-xs">
                        03
                    </div>
                    <span class="mt-3 text-[10px] font-semibold uppercase tracking-wider text-on-surface-variant/70">Tahap 3</span>
                    <span class="font-headline text-[11px] md:text-xs font-semibold text-on-surface-variant">Review & Otorisasi</span>
                </div>

                <!-- Step 4: Refund Berhasil -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-10 h-10 rounded-full bg-surface-container-highest border-2 border-outline-variant text-on-surface-variant flex items-center justify-center z-10 font-bold text-xs">
                        04
                    </div>
                    <span class="mt-3 text-[10px] font-semibold uppercase tracking-wider text-on-surface-variant/70">Tahap 4</span>
                    <span class="font-headline text-[11px] md:text-xs font-semibold text-on-surface-variant">Refund Berhasil</span>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('booking.cancellation.submit', $booking->booking_code) }}" method="POST" class="space-y-6">
        @csrf
        
        <!-- Box Detail Reservasi -->
        <div class="bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/20 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <span class="text-[11px] font-bold tracking-widest uppercase text-on-surface-variant">Reservasi Detail</span>
                <span class="px-2.5 py-1 bg-surface-container-high text-primary font-mono text-xs font-bold rounded-md">
                    {{ $booking->booking_code }}
                </span>
            </div>
            <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                <div class="w-full sm:w-28 h-24 rounded-xl overflow-hidden bg-surface-container flex-shrink-0">
                    <img class="w-full h-full object-cover" 
                         src="{{ $booking->room->roomType->image_url ?? $booking->room->image_url ?? '/images/the-emerald-sovereign-riverside-villa.jpg' }}" 
                         alt="{{ $booking->room->roomType->name ?? 'Sanctum' }}"/>
                </div>
                <div class="flex-grow space-y-2">
                    <h3 class="font-headline text-base font-bold text-on-surface">
                        {{ $booking->room->roomType->name ?? $booking->room->name ?? 'Sanctum Suite' }}
                    </h3>
                    <p class="text-xs text-on-surface-variant">
                        Unit #{{ $booking->room->room_number ?? '-' }} • {{ $booking->room->roomType->bed_type ?? 'King Bed' }} • Sanctuary Forest View
                    </p>
                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-outline-variant/15 text-xs">
                        <div>
                            <span class="text-on-surface-variant text-[10px] block uppercase font-bold">Jadwal Tamu</span>
                            <span class="font-semibold text-on-surface">
                                {{ \Carbon\Carbon::parse($booking->check_in)->format('d') }} - {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                            </span>
                        </div>
                        <div>
                            <span class="text-on-surface-variant text-[10px] block uppercase font-bold">Nama Pemesan</span>
                            <span class="font-semibold text-on-surface">
                                {{ $booking->guest?->full_name ?? $booking->guest_name ?? $booking->guest?->name ?? 'Guest Member' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Box Formulir Rekening Pencairan Dana (Disbursement) -->
        <div class="bg-surface-container-lowest rounded-2xl p-6 md:p-8 border border-outline-variant/20 shadow-sm space-y-5">
            <div>
                <h2 class="font-headline text-lg font-bold text-primary">Formulir Rekening Pencairan Dana</h2>
                <p class="text-xs text-on-surface-variant mt-1">
                    Guna mematuhi standar Anti-Money Laundering (AML), nama pemilik rekening wajib bersesuaian dengan identitas pemesan reservasi.
                </p>
            </div>

            <!-- Pilihan Metode Pencairan Dana -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-on-surface mb-2">
                    Pilihan Metode Pencairan Dana *
                </label>
                <select name="refund_method" id="refund-method-select" required onchange="handleMethodChange()"
                    class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-4 py-3 text-sm font-medium text-on-surface focus:ring-2 focus:ring-primary/20 focus:outline-none transition-all">
                    <option value="" disabled {{ old('refund_method') ? '' : 'selected' }}>Pilih Metode Pencairan Dana...</option>
                    <option value="bank_transfer" {{ old('refund_method') === 'bank_transfer' ? 'selected' : '' }}>Transfer Antar Bank (BCA, Mandiri, BNI, BRI, dll)</option>
                    <option value="ewallet" {{ old('refund_method') === 'ewallet' ? 'selected' : '' }}>E-Wallet (GoPay, ShopeePay, DANA, OVO)</option>
                </select>
            </div>

            <!-- Fields Khusus Bank Transfer (Muncul setelah memilih Transfer Antar Bank) -->
            <div id="bank-institution-wrapper" class="hidden">
                <label class="block text-xs font-bold uppercase tracking-wider text-on-surface mb-2">
                    Nama Institusi Perbankan Resmi *
                </label>
                <select name="bank_name" id="bank-name-select" onchange="handleInstitutionChange()"
                    class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-4 py-3 text-sm font-medium text-on-surface focus:ring-2 focus:ring-primary/20 focus:outline-none transition-all">
                    <option value="" disabled {{ old('bank_name') ? '' : 'selected' }}>Pilih Institusi Perbankan Resmi...</option>
                    <option value="BCA" {{ old('bank_name') === 'BCA' ? 'selected' : '' }}>Bank Central Asia (BCA)</option>
                    <option value="Mandiri" {{ old('bank_name') === 'Mandiri' ? 'selected' : '' }}>Bank Mandiri</option>
                    <option value="BNI" {{ old('bank_name') === 'BNI' ? 'selected' : '' }}>Bank Negara Indonesia (BNI)</option>
                    <option value="BRI" {{ old('bank_name') === 'BRI' ? 'selected' : '' }}>Bank Rakyat Indonesia (BRI)</option>
                    <option value="BSI" {{ old('bank_name') === 'BSI' ? 'selected' : '' }}>Bank Syariah Indonesia (BSI)</option>
                    <option value="CIMB Niaga" {{ old('bank_name') === 'CIMB Niaga' ? 'selected' : '' }}>CIMB Niaga</option>
                    <option value="Permata" {{ old('bank_name') === 'Permata' ? 'selected' : '' }}>Bank Permata</option>
                </select>
            </div>

            <!-- Fields Khusus E-Wallet (Muncul setelah memilih E-Wallet) -->
            <div id="ewallet-provider-wrapper" class="hidden">
                <label class="block text-xs font-bold uppercase tracking-wider text-on-surface mb-2">
                    Pilih Layanan E-Wallet *
                </label>
                <select name="ewallet_name" id="ewallet-name-select" onchange="handleInstitutionChange()"
                    class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-4 py-3 text-sm font-medium text-on-surface focus:ring-2 focus:ring-primary/20 focus:outline-none transition-all">
                    <option value="" disabled {{ old('ewallet_name') ? '' : 'selected' }}>Pilih Layanan E-Wallet...</option>
                    <option value="GoPay" {{ old('ewallet_name') === 'GoPay' ? 'selected' : '' }}>GoPay</option>
                    <option value="ShopeePay" {{ old('ewallet_name') === 'ShopeePay' ? 'selected' : '' }}>ShopeePay</option>
                    <option value="DANA" {{ old('ewallet_name') === 'DANA' ? 'selected' : '' }}>DANA</option>
                    <option value="OVO" {{ old('ewallet_name') === 'OVO' ? 'selected' : '' }}>OVO</option>
                </select>
            </div>

            <!-- Opsi Nomor Rekening, Nama Pemilik, dan Alasan (Muncul setelah memilih Institusi Bank atau E-Wallet) -->
            <div id="account-details-wrapper" class="hidden space-y-5 pt-2 border-t border-outline-variant/15">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label id="label-account-number" class="block text-xs font-bold uppercase tracking-wider text-on-surface mb-2">
                            Nomor Rekening Bank *
                        </label>
                        <input type="text" name="account_number" id="account-number-input" required
                            placeholder="Contoh: 8820194812"
                            value="{{ old('account_number') }}"
                            class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-4 py-3 text-sm font-mono text-on-surface focus:ring-2 focus:ring-primary/20 focus:outline-none transition-all"/>
                        <span id="hint-account-number" class="text-[10px] text-on-surface-variant mt-1 block">Hanya angka 8-16 digit tanpa spasi</span>
                    </div>
                    <div>
                        <label id="label-account-holder" class="block text-xs font-bold uppercase tracking-wider text-on-surface mb-2">
                            Nama Pemilik Rekening *
                        </label>
                        <input type="text" name="account_holder_name" id="account-holder-input" required
                            value="{{ old('account_holder_name') }}"
                            placeholder="Nama sesuai akun / buku tabungan"
                            class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-4 py-3 text-sm font-medium text-on-surface focus:ring-2 focus:ring-primary/20 focus:outline-none transition-all"/>
                        <span class="text-[10px] text-secondary mt-1 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">check_circle</span>
                            Wajib sesuai nama pemesan reservasi (AML Compliance)
                        </span>
                    </div>
                </div>

                <!-- Alasan / Catatan Tambahan (Opsional) -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-on-surface mb-2">
                        Alasan Pembatalan & Catatan Tambahan (Opsional)
                    </label>
                    <textarea name="user_notes" id="user-notes-input" rows="3"
                        placeholder="Tuliskan alasan pembatalan atau catatan tambahan untuk pihak hotel..."
                        class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-4 py-3 text-sm text-on-surface focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('user_notes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Box Gabungan: Kalkulasi Transparan, Syarat & Ketentuan, dan Konfirmasi Pembatalan -->
        <!-- Box ini akan muncul ketika user selesai mengisi Nomor Rekening & Nama Pemilik Rekening -->
        <div id="refund-calculation-box" class="hidden bg-surface-container-lowest rounded-2xl p-6 md:p-8 border border-primary/20 shadow-sm space-y-6 transition-all duration-300">
            <div class="flex items-center gap-3 border-b border-outline-variant/15 pb-4">
                <div class="w-10 h-10 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-[24px]">calculate</span>
                </div>
                <div>
                    <h2 class="font-headline text-lg font-bold text-primary">Rincian Perhitungan Refund</h2>
                    <p class="text-xs text-on-surface-variant">Rincian estimasi pengembalian dana berdasarkan kebijakan pembatalan reservasi.</p>
                </div>
            </div>

            <div class="space-y-3.5 text-xs text-on-surface-variant pb-5 border-b border-outline-variant/15">
                <div class="flex justify-between items-center">
                    <span>Nilai Pembayaran Awal Reservasi</span>
                    <span class="font-bold text-on-surface">Rp {{ number_format($policy['paid_amount'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span>Persentase Pengembalian</span>
                    <div class="flex flex-col items-end gap-0.5">
                        <span class="px-2 py-0.5 bg-secondary-container text-on-secondary-container font-bold rounded text-[11px] leading-tight">
                            {{ $policy['tier_label'] }} ({{ $policy['refund_percentage'] }}%)
                        </span>
                        <div class="inline-flex items-center gap-1 text-[10px] text-on-surface-variant whitespace-nowrap leading-none">
                            <span>Ketentuan Legal</span>
                            <button type="button" onclick="openPolicyModal()" 
                                class="text-primary hover:text-primary/70 transition-colors inline-flex items-center cursor-pointer p-0"
                                title="Lihat Ketentuan Legal Hotel">
                                <span class="material-symbols-outlined text-[13px] leading-none">info</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between items-center">
                    <span>Penalti Pembatalan (Cancellation Fee 10%)</span>
                    <span class="font-semibold text-error">Rp {{ number_format($policy['penalty_amount'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span>Biaya Administrasi Perbankan</span>
                    <span class="font-semibold text-on-surface">Rp {{ number_format($policy['admin_fee'] ?? 5000, 0, ',', '.') }} (Flat)</span>
                </div>
            </div>

            <!-- Total Estimasi Refund Diterima -->
            <div class="p-4 bg-secondary-container/30 border border-secondary/40 rounded-xl flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant block">Total Estimasi Refund Diterima</span>
                    <span class="font-headline text-2xl font-extrabold text-primary">
                        Rp {{ number_format($policy['refund_amount'], 0, ',', '.') }}
                    </span>
                </div>
                <div class="w-12 h-12 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">payments</span>
                </div>
            </div>

            <p class="text-[11px] text-on-surface-variant flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">schedule</span>
                Waktu Pencairan 1-3 Hari Kerja Perbankan
            </p>

            <!-- Agreement Checkbox -->
            <div class="pt-4 border-t border-outline-variant/15">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="agree_terms" id="agree-terms-cancellation" value="1" required
                        class="mt-1 rounded text-primary focus:ring-primary/30 border-outline-variant cursor-pointer"
                        onchange="updateCancellationSubmitState()"/>
                    <span class="text-xs text-on-surface-variant leading-relaxed">
                        Saya menyetujui pelepasan alokasi kamar <strong>{{ $booking->room->roomType->name ?? $booking->room->name ?? 'The Canopy Suite' }}</strong> kembali ke inventaris publik The Emerald Sovereign. Saya memahami dana pengembalian senilai <strong>Rp {{ number_format($policy['refund_amount'], 0, ',', '.') }}</strong> akan disalurkan ke rekening di atas setelah otorisasi tim finance.
                    </span>
                </label>
            </div>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button type="submit" id="btn-submit-cancellation" disabled
                    class="bg-primary text-on-primary px-6 py-3.5 rounded-xl font-bold text-sm flex items-center justify-center gap-2 hover:opacity-90 transition-opacity shadow-md disabled:opacity-50 disabled:cursor-not-allowed">
                    Konfirmasi & Ajukan Pembatalan
                </button>
                <a href="{{ route('booking.status', $booking->booking_code) }}"
                    class="bg-surface-container-low text-on-surface px-5 py-3.5 rounded-xl font-semibold text-xs uppercase tracking-wider flex items-center justify-center hover:bg-surface-container transition-colors">
                    Kembali ke Detail Reservasi
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Modal Ketentuan Legal Hotel -->
<div id="legal-policy-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface-container-lowest max-w-lg w-full rounded-2xl p-6 shadow-2xl border border-outline-variant/20 space-y-5 animate-in fade-in duration-200">
        <div class="flex items-start justify-between border-b border-outline-variant/15 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-[24px]">policy</span>
                </div>
                <div>
                    <h3 class="font-headline text-lg font-bold text-primary">Ketentuan Legal Hotel</h3>
                    <p class="text-xs text-on-surface-variant font-medium">Matriks Kebijakan Pembatalan & Pengembalian</p>
                </div>
            </div>
            <button type="button" onclick="closePolicyModal()" class="text-on-surface-variant hover:text-on-surface p-1 rounded-lg hover:bg-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <div class="space-y-3 text-xs">
            <!-- Rule 1: >= H-2 -->
            <div class="p-4 rounded-xl border {{ $policy['is_eligible'] ? 'bg-secondary-container/20 border-secondary/40' : 'bg-surface-container-low/40 border-outline-variant/20' }} flex items-start justify-between gap-3">
                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-secondary text-[20px] mt-0.5">check_circle</span>
                    <div>
                        <p class="font-bold text-on-surface text-sm">&ge; H-2 Sebelum Kedatangan (Batas Kalender 00:00)</p>
                        <p class="text-[11px] text-on-surface-variant mt-1 leading-relaxed">
                            Dipotong 10% dari biaya payment, pengembalian 90% saldo.
                        </p>
                    </div>
                </div>
                <span class="px-2.5 py-1 bg-secondary text-on-secondary font-bold text-[10px] rounded-md flex-shrink-0">
                    90% Refund
                </span>
            </div>

            <!-- Rule 2: < H-2 -->
            <div class="p-4 rounded-xl border {{ !$policy['is_eligible'] ? 'bg-error-container/20 border-error/40' : 'bg-surface-container-low/40 border-outline-variant/20' }} flex items-start justify-between gap-3">
                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-error text-[20px] mt-0.5">cancel</span>
                    <div>
                        <p class="font-bold text-on-surface text-sm">&lt; H-2 Sebelum Kedatangan (H-1 / Same-day)</p>
                        <p class="text-[11px] text-on-surface-variant mt-1 leading-relaxed">
                            Pembatalan diproses tanpa pengembalian dana.
                        </p>
                    </div>
                </div>
                <span class="px-2.5 py-1 bg-surface-container-high text-on-surface-variant font-bold text-[10px] rounded-md flex-shrink-0">
                    0% Refund
                </span>
            </div>
        </div>

        <div class="pt-2 flex justify-end">
            <button type="button" onclick="closePolicyModal()" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-primary text-on-primary hover:opacity-90 transition-opacity">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function handleMethodChange() {
        const methodSelect = document.getElementById('refund-method-select');
        const bankWrapper = document.getElementById('bank-institution-wrapper');
        const ewalletWrapper = document.getElementById('ewallet-provider-wrapper');
        const bankSelect = document.getElementById('bank-name-select');
        const ewalletSelect = document.getElementById('ewallet-name-select');
        const accNumberLabel = document.getElementById('label-account-number');
        const accHolderLabel = document.getElementById('label-account-holder');
        const accNumberInput = document.getElementById('account-number-input');
        const accNumberHint = document.getElementById('hint-account-number');

        const method = methodSelect.value;

        if (method === 'ewallet') {
            bankWrapper.classList.add('hidden');
            ewalletWrapper.classList.remove('hidden');
            bankSelect.removeAttribute('required');
            ewalletSelect.setAttribute('required', 'required');

            accNumberLabel.innerText = "Nomor Handphone E-Wallet *";
            accHolderLabel.innerText = "Nama Pengguna Akun E-Wallet *";
            accNumberInput.placeholder = "Contoh: 081234567890";
            accNumberHint.innerText = "Nomor telepon aktif yang terdaftar di akun e-wallet";
        } else if (method === 'bank_transfer') {
            bankWrapper.classList.remove('hidden');
            ewalletWrapper.classList.add('hidden');
            bankSelect.setAttribute('required', 'required');
            ewalletSelect.removeAttribute('required');

            accNumberLabel.innerText = "Nomor Rekening Bank *";
            accHolderLabel.innerText = "Nama Pemilik Rekening *";
            accNumberInput.placeholder = "Contoh: 8820194812";
            accNumberHint.innerText = "Hanya angka 8-16 digit tanpa spasi";
        } else {
            bankWrapper.classList.add('hidden');
            ewalletWrapper.classList.add('hidden');
            bankSelect.removeAttribute('required');
            ewalletSelect.removeAttribute('required');
        }

        handleInstitutionChange();
    }

    function handleInstitutionChange() {
        const method = document.getElementById('refund-method-select').value;
        const bankSelect = document.getElementById('bank-name-select');
        const ewalletSelect = document.getElementById('ewallet-name-select');
        const detailsWrapper = document.getElementById('account-details-wrapper');

        let isSelected = false;
        if (method === 'bank_transfer' && bankSelect.value !== '') {
            isSelected = true;
        } else if (method === 'ewallet' && ewalletSelect.value !== '') {
            isSelected = true;
        }

        if (isSelected) {
            detailsWrapper.classList.remove('hidden');
        } else {
            detailsWrapper.classList.add('hidden');
        }

        checkAccountInputs();
    }

    function updateCancellationSubmitState() {
        const btn = document.getElementById('btn-submit-cancellation');
        const checkbox = document.getElementById('agree-terms-cancellation');
        if (btn && checkbox) {
            btn.disabled = !checkbox.checked;
        }
    }

    function checkAccountInputs() {
        const detailsWrapper = document.getElementById('account-details-wrapper');
        const accNumberInput = document.getElementById('account-number-input');
        const accHolderInput = document.getElementById('account-holder-input');
        const calcBox = document.getElementById('refund-calculation-box');

        const isDetailsVisible = !detailsWrapper.classList.contains('hidden');
        const hasNumber = accNumberInput && accNumberInput.value.trim().length > 0;
        const hasHolder = accHolderInput && accHolderInput.value.trim().length > 0;

        if (isDetailsVisible && hasNumber && hasHolder) {
            calcBox.classList.remove('hidden');
        } else {
            calcBox.classList.add('hidden');
        }
    }

    function openPolicyModal() {
        document.getElementById('legal-policy-modal').classList.remove('hidden');
    }

    function closePolicyModal() {
        document.getElementById('legal-policy-modal').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const accNumberInput = document.getElementById('account-number-input');
        const accHolderInput = document.getElementById('account-holder-input');

        if (accNumberInput) {
            accNumberInput.addEventListener('input', checkAccountInputs);
        }
        if (accHolderInput) {
            accHolderInput.addEventListener('input', checkAccountInputs);
        }

        handleMethodChange();
        updateCancellationSubmitState();
    });
</script>
@endsection
