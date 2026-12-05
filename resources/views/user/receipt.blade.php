<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Kuitansi Pembayaran #{{ $booking->booking_code }} | The Emerald Sovereign Hotel</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#082717",
                        "primary-container": "#1f3d2b",
                        "on-primary": "#ffffff",
                        "secondary": "#3b6847",
                        "gold": "#e3c281",
                        "surface": "#fbf9f5",
                        "surface-low": "#f5f3ef",
                        "on-surface": "#1b1c1a",
                        "outline-variant": "#c2c8c1"
                    },
                    fontFamily: {
                        "headline": ["Manrope", "sans-serif"],
                        "body": ["Plus Jakarta Sans", "sans-serif"]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        h1, h2, h3, h4, .brand-font { 
            font-family: 'Manrope', sans-serif; 
        }
        
        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        @media print {
            html, body {
                width: 100% !important;
                height: 100% !important;
                background: #ffffff !important;
                color: #000000 !important;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
            .receipt-wrapper {
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            .receipt-card {
                box-shadow: none !important;
                border: 1px solid #e5e7eb !important;
                border-radius: 0 !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 24px 28px !important;
                page-break-inside: avoid !important;
                page-break-after: avoid !important;
            }
        }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen">
    <div class="receipt-wrapper max-w-4xl mx-auto px-4 sm:px-6 md:px-8 py-6 flex flex-col gap-5">
        
        <!-- Header Actions (Hidden saat dicetak/PDF) -->
        <header class="flex justify-between items-center no-print bg-white p-3.5 rounded-2xl shadow-sm border border-outline-variant/20">
            <a class="flex items-center gap-2 group text-primary font-bold text-xs uppercase tracking-wider hover:opacity-80 transition" href="{{ route('booking.status', $booking->booking_code) }}">
                <span class="material-symbols-outlined text-[18px] p-1.5 bg-surface-low rounded-full group-hover:-translate-x-1 transition-transform">arrow_back</span>
                <span>Kembali ke Status Reservasi</span>
            </a>
            <div class="hidden sm:flex items-center gap-3">
                <button onclick="window.print()" class="bg-primary text-gold px-4 py-2 rounded-xl font-headline font-bold text-xs tracking-wider uppercase hover:bg-primary-container transition flex items-center gap-2 shadow-md">
                    <span class="material-symbols-outlined text-[16px]">print</span>
                    <span>Download / Cetak PDF</span>
                </button>
            </div>
        </header>

        <!-- Mobile Portrait Download-Only Card -->
        <div class="sm:hidden no-print bg-white rounded-2xl shadow-xl border border-outline-variant/20 p-6 text-center space-y-5">
            <div class="w-16 h-16 bg-surface-low rounded-full flex items-center justify-center mx-auto">
                <span class="material-symbols-outlined text-3xl text-primary">receipt_long</span>
            </div>
            <div>
                <h1 class="font-headline text-xl font-extrabold text-primary">Official Receipt</h1>
                <p class="text-xs text-gray-500 font-mono mt-1">#{{ $booking->booking_code }}</p>
            </div>
            <button onclick="window.print()" class="w-full bg-primary text-gold px-5 py-3.5 rounded-xl font-headline font-bold text-xs tracking-wider uppercase hover:bg-primary-container transition flex items-center justify-center gap-2 shadow-md">
                <span class="material-symbols-outlined text-[18px]">download</span>
                <span>Download / Cetak PDF</span>
            </button>
        </div>

        <!-- Main Receipt Document Canvas -->
        <main class="hidden sm:flex w-full justify-center">
            <div class="receipt-card w-full bg-white shadow-xl rounded-2xl overflow-hidden relative border border-outline-variant/30">
                
                <!-- Gold Accent Top Border -->
                <div class="h-2 bg-gradient-to-r from-primary via-[#1f3d2b] to-gold"></div>

                <div class="p-6 sm:p-8 space-y-6">
                    
                    <!-- Header Nota: Logo & Brand -->
                    <div class="flex justify-between items-center gap-4 pb-5 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="h-10 w-auto object-contain" />
                            <div>
                                <span class="font-headline text-base sm:text-lg font-extrabold tracking-tighter text-primary leading-none block">THE EMERALD SOVEREIGN</span>
                                <span class="text-[8px] uppercase tracking-[0.25em] text-secondary font-semibold mt-0.5 block">Luxury Hotel &amp; Sanctuary</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <h1 class="text-2xl font-headline font-extrabold tracking-tight text-primary leading-none">KUITANSI PEMBAYARAN</h1>
                            <p class="text-[11px] text-gray-500 font-mono mt-1">#{{ $booking->booking_code }}</p>
                        </div>
                    </div>

                    <!-- Meta Info Grid & Paid Stamp -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-surface-low p-4 rounded-xl border border-outline-variant/15 items-start sm:items-center">
                        <div class="space-y-0.5">
                            <span class="text-[9px] font-bold uppercase tracking-wider text-gray-400 block">Status Transaksi</span>
                            <div>
                                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    <span class="material-symbols-outlined text-[14px]">verified</span> PEMBAYARAN LUNAS (PAID)
                                </span>
                            </div>
                        </div>
                        <div class="space-y-0.5 sm:text-right">
                            @php
                                $payment = $booking->successfulPayment ?? $booking->payments()->where('internal_status', 'paid')->latest()->first();
                                $paidAt = $payment->paid_at ?? $booking->updated_at;
                            @endphp
                            <span class="text-[9px] font-bold uppercase tracking-wider text-gray-400 block">Waktu Pembayaran</span>
                            <div class="text-xs font-bold text-primary">
                                {{ \Carbon\Carbon::parse($paidAt)->translatedFormat('d F Y, H:i') }} WIB
                            </div>
                            <div class="text-[10px] text-gray-500">
                                Ref: <span class="font-mono text-gray-700">{{ $payment->order_id ?? $booking->booking_code }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Bill From & Received From -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 text-xs">
                        <div class="space-y-1 min-w-0">
                            <h3 class="text-[9px] font-headline uppercase tracking-[0.2em] text-gray-400 font-extrabold">Diterbitkan Oleh</h3>
                            <div class="leading-snug text-gray-700">
                                <p class="font-bold text-xs text-primary">The Emerald Sovereign Hotel</p>
                                <p>Jl. Sovereign Boulevard No. 1, Jakarta</p>
                                <p class="text-gray-500 text-[11px] break-all">reservations@theemeraldsovereign.com</p>
                            </div>
                        </div>
                        <div class="space-y-1 sm:text-right min-w-0">
                            <h3 class="text-[9px] font-headline uppercase tracking-[0.2em] text-gray-400 font-extrabold">Diterima Dari</h3>
                            <div class="leading-snug text-gray-700">
                                <p class="font-bold text-xs text-primary break-words">{{ $booking->guest_name }}</p>
                                <p class="break-all">{{ $booking->guest_email }}</p>
                                <p class="text-gray-500 text-[11px]">{{ $booking->guest_phone ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Table of Items -->
                    <div class="overflow-x-auto border border-outline-variant/20 rounded-xl">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-surface-low border-b border-outline-variant/20 text-gray-600 font-bold uppercase tracking-wider text-[9px]">
                                    <th class="py-2.5 px-3.5">Keterangan Layanan</th>
                                    <th class="py-2.5 px-3 text-center">Unit</th>
                                    <th class="py-2.5 px-3 text-center">Durasi</th>
                                    <th class="py-2.5 px-3 text-right">Tarif / Malam</th>
                                    <th class="py-2.5 px-3.5 text-right">Jumlah Dibayar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @php
                                    $nights = \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) ?: 1;
                                    $pricePerNight = $booking->total_price / $nights;
                                @endphp
                                <tr>
                                    <td class="py-3 px-3.5">
                                        <p class="font-bold text-primary text-xs">{{ $booking->room->roomType->name ?? $booking->room->name ?? 'Luxury Suite' }}</p>
                                        <p class="text-[10px] text-gray-500 mt-0.5">
                                            {{ \Carbon\Carbon::parse($booking->check_in)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($booking->check_out)->translatedFormat('d M Y') }}
                                        </p>
                                    </td>
                                    <td class="py-3 px-3 text-center font-bold text-gray-700">
                                        No. {{ $booking->room->room_number ?? '-' }}
                                    </td>
                                    <td class="py-3 px-3 text-center text-gray-700">
                                        {{ $nights }} Malam
                                    </td>
                                    <td class="py-3 px-3 text-right text-gray-700 whitespace-nowrap">
                                        Rp {{ number_format($pricePerNight, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-3.5 text-right font-bold text-primary whitespace-nowrap">
                                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Payment Method & Total Paid -->
                    <div class="flex justify-between items-start gap-6 pt-1">
                        <div class="text-[11px] text-gray-500 max-w-xs space-y-1">
                            <span class="font-bold uppercase tracking-wider text-[9px] text-gray-400 block">Metode Pembayaran</span>
                            <p class="text-gray-700 font-medium flex items-center gap-1">
                                <span class="material-symbols-outlined text-[15px] text-secondary">credit_card</span>
                                <span>{{ strtoupper($payment->payment_type ?? 'Midtrans Payment Gateway') }}</span>
                            </p>
                            <p class="text-[10px] text-gray-400 leading-tight">Bukti pembayaran sah yang diterbitkan secara elektronik oleh sistem reservasi hotel.</p>
                        </div>
                        <div class="w-64 space-y-1.5 text-xs">
                            <div class="flex justify-between items-center text-gray-600">
                                <span>Total Tagihan</span>
                                <span class="font-semibold text-gray-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-gray-600">
                                <span>Pajak &amp; Biaya</span>
                                <span class="font-semibold text-gray-800">Rp 0 (Termasuk)</span>
                            </div>
                            <div class="h-px bg-gray-200 w-full my-1"></div>
                            <div class="flex justify-between items-center">
                                <span class="font-headline font-extrabold text-secondary text-xs uppercase">Total Lunas</span>
                                <span class="font-headline font-extrabold text-secondary text-base text-right">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Note & Electronic Auth -->
                    <div class="pt-5 border-t border-gray-100 flex justify-between items-center gap-4">
                        <div class="text-[9px] uppercase tracking-[0.2em] text-gray-400 leading-relaxed max-w-sm">
                            Harap tunjukkan kuitansi ini atau kartu identitas resmi saat proses check-in di meja resepsionis.
                        </div>
                        <div class="text-right">
                            <span class="text-[8px] uppercase tracking-wider text-gray-400 block">Otentikasi Elektronik</span>
                            <span class="font-headline font-extrabold text-[11px] text-primary block leading-tight">THE EMERALD SOVEREIGN</span>
                            <span class="text-[8px] text-emerald-700 font-bold block mt-0.5">&check; Sah &amp; Terverifikasi Finance</span>
                        </div>
                    </div>

                </div>
            </div>
        </main>

        <!-- Web Footer (Hidden saat print) -->
        <footer class="text-center text-xs text-gray-400 no-print py-2">
            &copy; {{ date('Y') }} The Emerald Sovereign Hotel. All rights reserved.
        </footer>
    </div>
</body>
</html>
