@extends('layouts.receptionist')

@section('title', 'Detail Reservasi #' . $booking->booking_code . ' | Receptionist Desk')

@section('content')
<main class="flex-1 flex flex-col h-screen overflow-y-auto bg-[#fbf9f5]">
    <!-- Top Header -->
    <header class="h-20 bg-white/80 backdrop-blur-md border-b border-[#e4e2de] px-8 flex items-center justify-between sticky top-0 z-20">
        <div class="flex items-center gap-4">
            <a href="{{ route('receptionist.reservations') }}" class="p-2 hover:bg-gray-100 rounded-xl transition text-gray-600 flex items-center justify-center">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl font-bold font-['Manrope'] text-[#082717]">
                        Reservasi #{{ $booking->booking_code }}
                    </h1>
                    @if($booking->status === 'confirmed')
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800">Confirmed</span>
                    @elseif($booking->status === 'checked_in')
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#082717] text-[#e3c281]">Checked In</span>
                    @elseif($booking->status === 'checked_out')
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-gray-200 text-gray-800">Checked Out</span>
                    @elseif($booking->status === 'pending_payment')
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800">Pending Payment</span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-red-100 text-red-800">{{ $booking->status }}</span>
                    @endif
                </div>
                <p class="text-xs text-[#727972]">Dibuat pada {{ $booking->created_at ? $booking->created_at->format('d M Y, H:i') : now()->format('d M Y, H:i') }} WIB</p>
            </div>
        </div>

        <!-- Quick Action Trigger Header -->
        <div class="flex items-center gap-3">
            @if($booking->isConfirmed())
                <button type="button" onclick="openCheckInModal()" class="px-4 py-2 bg-[#082717] text-[#e3c281] rounded-xl text-xs font-bold hover:bg-[#1f3d2b] transition flex items-center gap-1.5 shadow-md shadow-[#082717]/10">
                    <span class="material-symbols-outlined text-[18px]">key</span> Proses Check-In
                </button>
            @elseif($booking->isCheckedIn())
                <button type="button" onclick="openCheckOutModal()" class="px-4 py-2 bg-amber-600 text-white rounded-xl text-xs font-bold hover:bg-amber-700 transition flex items-center gap-1.5 shadow-md shadow-amber-600/10">
                    <span class="material-symbols-outlined text-[18px]">logout</span> Proses Check-Out
                </button>
            @endif
        </div>
    </header>

    <div class="p-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-semibold flex items-center gap-2 shadow-sm">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl text-xs font-semibold flex items-center gap-2 shadow-sm">
                <span class="material-symbols-outlined text-[18px]">error</span>
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Kiri: Detail Informasi (2 Col) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Card A: Identitas Tamu -->
                <div class="bg-white p-6 rounded-2xl border border-[#e4e2de] shadow-sm">
                    <h3 class="text-xs font-bold text-[#082717] uppercase tracking-wider border-b border-[#e4e2de] pb-3 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#3b6847]">person</span>
                        Identitas Tamu / Pelanggan
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-[#727972] block">Nama Lengkap</span>
                            <span class="font-bold text-sm text-[#1b1c1a] block mt-0.5">{{ $booking->guest_name }}</span>
                        </div>
                        <div>
                            <span class="text-[#727972] block">Alamat Email</span>
                            <span class="font-medium text-[#1b1c1a] block mt-0.5">{{ $booking->guest_email }}</span>
                        </div>
                        <div>
                            <span class="text-[#727972] block">Nomor Telepon</span>
                            <span class="font-medium text-[#1b1c1a] block mt-0.5">{{ $booking->guest_phone ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[#727972] block">ID Tamu Terdaftar</span>
                            <span class="font-medium text-[#1b1c1a] block mt-0.5">#GST-{{ str_pad($booking->guest_id ?? 1, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Card B: Informasi Kamar & Reservasi -->
                <div class="bg-white p-6 rounded-2xl border border-[#e4e2de] shadow-sm">
                    <h3 class="text-xs font-bold text-[#082717] uppercase tracking-wider border-b border-[#e4e2de] pb-3 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#3b6847]">bed</span>
                        Informasi Kamar &amp; Reservasi
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="text-[#727972] block">Tipe Kamar</span>
                            <span class="font-bold text-sm text-[#1b1c1a] block mt-0.5">{{ $booking->room->roomType->name ?? 'Luxury Room' }}</span>
                        </div>
                        <div>
                            <span class="text-[#727972] block">Unit Kamar Terisi</span>
                            <span class="font-extrabold text-sm text-[#082717] block mt-0.5">Unit {{ $booking->room->room_number ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[#727972] block">Status Kamar Fisik</span>
                            <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider {{ ($booking->room->status ?? '') === 'occupied' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                {{ $booking->room->status ?? 'available' }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs mt-4 pt-4 border-t border-dashed border-[#e4e2de]">
                        <div>
                            <span class="text-[#727972] block">Tanggal Check-In</span>
                            <span class="font-semibold text-[#1b1c1a] block mt-0.5">{{ \Carbon\Carbon::parse($booking->check_in)->translatedFormat('l, d F Y') }}</span>
                            <span class="text-[11px] text-[#727972]">Standar 14:00 WIB</span>
                        </div>
                        <div>
                            <span class="text-[#727972] block">Tanggal Check-Out</span>
                            <span class="font-semibold text-[#1b1c1a] block mt-0.5">{{ \Carbon\Carbon::parse($booking->check_out)->translatedFormat('l, d F Y') }}</span>
                            <span class="text-[11px] text-[#727972]">Maks. 12:00 WIB</span>
                        </div>
                        <div>
                            <span class="text-[#727972] block">Durasi Menginap</span>
                            <span class="font-bold text-sm text-[#082717] block mt-0.5">{{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) ?: 1 }} Malam</span>
                        </div>
                    </div>
                </div>

                <!-- Card C: Rincian Keuangan & Pembayaran -->
                <div class="bg-white p-6 rounded-2xl border border-[#e4e2de] shadow-sm">
                    <h3 class="text-xs font-bold text-[#082717] uppercase tracking-wider border-b border-[#e4e2de] pb-3 mb-4 flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#3b6847]">payments</span>
                            Rincian Pembayaran
                        </span>
                        <div class="flex gap-2">
                            <a href="{{ route('booking.receipt', $booking->booking_code) }}" target="_blank" class="text-[11px] text-[#3b6847] hover:underline font-bold flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">receipt_long</span> Kuitansi
                            </a>
                            <a href="{{ route('booking.invoice', $booking->booking_code) }}" target="_blank" class="text-[11px] text-[#3b6847] hover:underline font-bold flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">description</span> Invoice
                            </a>
                        </div>
                    </h3>

                    <div class="space-y-3 text-xs">
                        <div class="flex justify-between items-center py-1">
                            <span class="text-[#727972]">Total Tagihan Reservasi</span>
                            <span class="font-extrabold text-base text-[#082717]">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>

                        <!-- Riwayat Pembayaran Payment Gateway -->
                        @if($booking->payments->isNotEmpty())
                            <div class="mt-3 pt-3 border-t border-[#e4e2de]">
                                <span class="text-[11px] font-bold text-[#727972] uppercase tracking-wider block mb-2">Riwayat Transaksi Gateway</span>
                                <div class="space-y-2">
                                    @foreach($booking->payments as $payment)
                                    <div class="p-3 bg-[#fbf9f5] rounded-xl flex items-center justify-between border border-[#e4e2de]">
                                        <div>
                                            <div class="font-semibold text-[#1b1c1a] flex items-center gap-1.5">
                                                <span>{{ strtoupper($payment->payment_type ?? 'Midtrans') }}</span>
                                                <span class="text-[11px] font-mono text-gray-400">({{ $payment->order_id }})</span>
                                            </div>
                                            <div class="text-[10px] text-[#727972]">{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y, H:i') : $payment->created_at->format('d M Y, H:i') }} WIB</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-bold text-[#1b1c1a]">Rp {{ number_format($payment->gross_amount, 0, ',', '.') }}</div>
                                            @if($payment->internal_status === 'paid')
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">Lunas</span>
                                            @else
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200">{{ $payment->internal_status }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Status Menginap Aktual (StayRecord) & Aksi Check-in/out -->
            <div class="space-y-6">
                <!-- Stay Record Card -->
                <div class="bg-white p-6 rounded-2xl border border-[#e4e2de] shadow-sm" id="actions">
                    <h3 class="text-xs font-bold text-[#082717] uppercase tracking-wider border-b border-[#e4e2de] pb-3 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#3b6847]">hotel</span>
                        Pencatatan Aktivitas Menginap
                    </h3>

                    @php
                        $stay = $booking->stayRecord;
                    @endphp

                    <div class="space-y-4 text-xs">
                        <!-- Status Menginap -->
                        <div class="p-4 rounded-xl {{ $booking->isCheckedIn() ? 'bg-emerald-50 border border-emerald-200' : ($booking->isCheckedOut() ? 'bg-gray-100 border border-gray-200' : 'bg-amber-50 border border-amber-200') }}">
                            <span class="text-[11px] font-bold text-[#727972] uppercase tracking-wider block">Status Aktivitas Tamu</span>
                            <span class="text-sm font-extrabold text-[#082717] block mt-1">
                                @if($booking->isCheckedIn())
                                    <span class="text-emerald-800 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px]">check_circle</span> Tamu Sedang Menginap (In-House)
                                    </span>
                                @elseif($booking->isCheckedOut())
                                    <span class="text-gray-700 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px]">task_alt</span> Selesai Menginap (Checked-Out)
                                    </span>
                                @elseif($booking->isConfirmed())
                                    <span class="text-amber-800 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px]">schedule</span> Menunggu Kedatangan Tamu
                                    </span>
                                @else
                                    <span class="text-gray-500">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span>
                                @endif
                            </span>
                        </div>

                        <!-- Riwayat Check-In Aktual -->
                        <div class="p-3 bg-[#fbf9f5] rounded-xl border border-[#e4e2de]">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-[#082717] flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px] text-[#3b6847]">login</span> Waktu Check-In Aktual
                                </span>
                                @if($stay && $stay->check_in_time)
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded">Tercatat</span>
                                @else
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-gray-100 text-gray-500 rounded">Belum</span>
                                @endif
                            </div>
                            @if($stay && $stay->check_in_time)
                                <div class="font-semibold text-sm text-[#1b1c1a] mt-1">{{ $stay->check_in_time->format('d M Y, H:i:s') }} WIB</div>
                                <div class="text-[11px] text-[#727972] mt-0.5">Dicatat oleh Admin: <strong>{{ $stay->checkInAdmin->name ?? 'Admin' }}</strong></div>
                            @else
                                <div class="text-[11px] text-gray-400 italic mt-1">Tamu belum melakukan check-in di hotel.</div>
                            @endif
                        </div>

                        <!-- Riwayat Check-Out Aktual -->
                        <div class="p-3 bg-[#fbf9f5] rounded-xl border border-[#e4e2de]">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-[#082717] flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px] text-amber-600">logout</span> Waktu Check-Out Aktual
                                </span>
                                @if($stay && $stay->check_out_time)
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded">Tercatat</span>
                                @else
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-gray-100 text-gray-500 rounded">Belum</span>
                                @endif
                            </div>
                            @if($stay && $stay->check_out_time)
                                <div class="font-semibold text-sm text-[#1b1c1a] mt-1">{{ $stay->check_out_time->format('d M Y, H:i:s') }} WIB</div>
                                <div class="text-[11px] text-[#727972] mt-0.5">Dicatat oleh Admin: <strong>{{ $stay->checkOutAdmin->name ?? 'Admin' }}</strong></div>
                            @else
                                <div class="text-[11px] text-gray-400 italic mt-1">Tamu belum check-out.</div>
                            @endif
                        </div>

                        <!-- Catatan Operasional -->
                        @if($stay && $stay->notes)
                            <div class="p-3 bg-white rounded-xl border border-[#e4e2de]">
                                <span class="text-[11px] font-bold text-[#727972] uppercase tracking-wider block mb-1">Catatan Admin &amp; Kondisi Kamar</span>
                                <p class="text-xs text-gray-800 leading-relaxed">{{ $stay->notes }}</p>
                            </div>
                        @endif

                        <!-- Tombol Aksi Utama -->
                        <div class="pt-2">
                            @if($booking->isConfirmed())
                                <button type="button" onclick="openCheckInModal()" class="w-full py-3 bg-[#082717] text-[#e3c281] rounded-xl text-xs font-bold hover:bg-[#1f3d2b] transition flex items-center justify-center gap-2 shadow-lg shadow-[#082717]/20">
                                    <span class="material-symbols-outlined text-[18px]">key</span>
                                    Catat Check-In Tamu
                                </button>
                            @elseif($booking->isCheckedIn())
                                <button type="button" onclick="openCheckOutModal()" class="w-full py-3 bg-amber-600 text-white rounded-xl text-xs font-bold hover:bg-amber-700 transition flex items-center justify-center gap-2 shadow-lg shadow-amber-600/20">
                                    <span class="material-symbols-outlined text-[18px]">logout</span>
                                    Catat Check-Out Tamu
                                </button>
                            @elseif($booking->isCheckedOut())
                                <div class="p-3 bg-gray-100 text-gray-600 rounded-xl text-center text-xs font-semibold">
                                    <span class="material-symbols-outlined text-[16px] inline-block align-middle">done_all</span>
                                    Siklus reservasi ini telah selesai secara penuh.
                                </div>
                            @else
                                <div class="p-3 bg-amber-50 text-amber-800 rounded-xl text-center text-xs font-semibold">
                                    Check-in hanya dapat dilakukan setelah status reservasi 'Confirmed' dan pembayaran lunas.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal Check-In -->
<div id="checkInModal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 class="text-sm font-bold text-[#082717] flex items-center gap-2">
                <span class="material-symbols-outlined text-[#3b6847]">key</span>
                Konfirmasi Check-In Tamu
            </h3>
            <button type="button" onclick="closeCheckInModal()" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form action="{{ route('receptionist.checkin', $booking->id) }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div class="p-3 bg-emerald-50 text-emerald-900 rounded-xl text-xs space-y-1">
                <p><strong>Nama Tamu:</strong> {{ $booking->guest_name }}</p>
                <p><strong>Alokasi Unit:</strong> {{ $booking->room->roomType->name ?? 'Room' }} - Unit {{ $booking->room->room_number ?? '-' }}</p>
                <p><strong>Waktu Server:</strong> {{ now()->format('d M Y, H:i') }} WIB</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pemeriksaan Identitas Tamu (Wajib)</label>
                <label class="flex items-start gap-2 p-3 bg-gray-50 rounded-xl border border-gray-200 text-xs text-gray-700 cursor-pointer">
                    <input type="checkbox" required class="mt-0.5 rounded text-[#082717] focus:ring-[#082717]">
                    <span>Saya telah memverifikasi identitas asli tamu (KTP / Paspor / SIM) sesuai dengan data pemesan.</span>
                </label>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                <textarea name="notes" rows="2" placeholder="Contoh: Tamu meminta extra keycard / early check-in..." class="w-full text-xs p-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-[#082717] focus:border-[#082717]"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeCheckInModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-[#082717] text-[#e3c281] text-xs font-bold rounded-xl hover:bg-[#1f3d2b] transition flex items-center gap-1 shadow-md">
                    <span class="material-symbols-outlined text-[16px]">check</span> Konfirmasi Check-In
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Check-Out -->
<div id="checkOutModal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 class="text-sm font-bold text-amber-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-amber-600">logout</span>
                Konfirmasi Check-Out Tamu
            </h3>
            <button type="button" onclick="closeCheckOutModal()" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form action="{{ route('receptionist.checkout', $booking->id) }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div class="p-3 bg-amber-50 text-amber-900 rounded-xl text-xs space-y-1">
                <p><strong>Nama Tamu:</strong> {{ $booking->guest_name }}</p>
                <p><strong>Unit Kamar:</strong> Unit {{ $booking->room->room_number ?? '-' }}</p>
                <p><strong>Waktu Server:</strong> {{ now()->format('d M Y, H:i') }} WIB</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Hasil Pemeriksaan Kondisi Kamar</label>
                <select name="room_condition" class="w-full text-xs p-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-[#082717] focus:border-[#082717]">
                    <option value="Kondisi kamar baik & fasilitas lengkap">Kondisi kamar baik &amp; fasilitas lengkap</option>
                    <option value="Ada konsumsi minibar">Ada konsumsi minibar</option>
                    <option value="Kerusakan / kehilangan fasilitas kamar">Kerusakan / kehilangan fasilitas kamar</option>
                    <option value="Late check-out melebihi batas waktu">Late check-out melebihi batas waktu</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Biaya Tambahan / Denda (Rp)</label>
                <input type="number" name="extra_charge" value="0" min="0" placeholder="0" class="w-full text-xs p-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-[#082717] focus:border-[#082717]">
                <span class="text-[10px] text-gray-500 mt-1 block">Biarkan 0 jika tidak ada biaya tambahan atau kerusakan.</span>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan Tambahan</label>
                <textarea name="notes" rows="2" placeholder="Contoh: Kunci kamar telah diserahkan kembali lengkap..." class="w-full text-xs p-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-[#082717] focus:border-[#082717]"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeCheckOutModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-amber-600 text-white text-xs font-bold rounded-xl hover:bg-amber-700 transition flex items-center gap-1 shadow-md">
                    <span class="material-symbols-outlined text-[16px]">check</span> Selesaikan Check-Out
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCheckInModal() {
        document.getElementById('checkInModal').classList.remove('hidden');
    }
    function closeCheckInModal() {
        document.getElementById('checkInModal').classList.add('hidden');
    }
    function openCheckOutModal() {
        document.getElementById('checkOutModal').classList.remove('hidden');
    }
    function closeCheckOutModal() {
        document.getElementById('checkOutModal').classList.add('hidden');
    }
</script>
@endsection
