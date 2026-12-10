<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}"/>
    <title>Rooms &amp; Suites — The Emerald Sovereign</title>
    <meta name="description" content="Explore curated luxury suites and private villas at The Emerald Sovereign. Check availability and book your stay directly."/>
    <meta name="robots" content="index, follow"/>
    <link rel="canonical" href="{{ url('/rooms') }}"/>
    <meta property="og:site_name" content="The Emerald Sovereign"/>
    <meta property="og:type" content="website"/>
    <meta property="og:title" content="Rooms &amp; Suites — The Emerald Sovereign"/>
    <meta property="og:description" content="Explore curated luxury suites and private villas at The Emerald Sovereign. Check availability and book your stay directly."/>
    <meta property="og:url" content="{{ url('/rooms') }}"/>
    <meta property="og:image" content="{{ asset('images/the-emerald-sovereign-luxury-suite-interior.jpg') }}"/>
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:title" content="Rooms &amp; Suites — The Emerald Sovereign"/>
    <meta name="twitter:description" content="Explore curated luxury suites and private villas at The Emerald Sovereign. Check availability and book your stay directly."/>
    <meta name="twitter:image" content="{{ asset('images/the-emerald-sovereign-luxury-suite-interior.jpg') }}"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Plus+Jakarta+Sans:wght@300;400;500;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-error": "#ffffff",
                        "surface-container": "#efeeea",
                        "tertiary-fixed": "#ffdf9f",
                        "secondary-fixed-dim": "#a1d2aa",
                        "surface-container-low": "#f5f3ef",
                        "tertiary-container": "#483400",
                        "surface-container-highest": "#e4e2de",
                        "on-surface": "#1b1c1a",
                        "primary-fixed": "#c8ebd1",
                        "on-primary-container": "#87a890",
                        "primary-container": "#1f3d2b",
                        "tertiary": "#2e2000",
                        "on-tertiary": "#ffffff",
                        "inverse-on-surface": "#f2f0ec",
                        "on-tertiary-fixed": "#261a00",
                        "on-tertiary-fixed-variant": "#5a430e",
                        "surface-dim": "#dbdad6",
                        "on-surface-variant": "#424843",
                        "secondary-container": "#bcefc5",
                        "on-tertiary-container": "#bb9c5f",
                        "background": "#fbf9f5",
                        "outline": "#727972",
                        "surface-container-high": "#eae8e4",
                        "on-primary": "#ffffff",
                        "outline-variant": "#c2c8c1",
                        "tertiary-fixed-dim": "#e3c281",
                        "on-secondary-container": "#416e4d",
                        "error-container": "#ffdad6",
                        "on-primary-fixed": "#022111",
                        "inverse-surface": "#30312e",
                        "error": "#ba1a1a",
                        "on-error-container": "#93000a",
                        "primary": "#082717",
                        "inverse-primary": "#accfb6",
                        "primary-fixed-dim": "#accfb6",
                        "on-background": "#1b1c1a",
                        "on-secondary": "#ffffff",
                        "secondary": "#3b6847",
                        "on-secondary-fixed": "#00210d",
                        "surface-variant": "#e4e2de",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed-variant": "#2f4d3a",
                        "surface-bright": "#fbf9f5",
                        "surface-tint": "#466551",
                        "secondary-fixed": "#bcefc5",
                        "on-secondary-fixed-variant": "#234f31",
                        "surface": "#fbf9f5"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "fontFamily": {
                        "headline": ["Manrope"],
                        "body": ["Plus Jakarta Sans"],
                        "label": ["Plus Jakarta Sans"]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fbf9f5; }
        h1, h2, h3, h4 { font-family: 'Manrope', sans-serif; }
        .glass-panel {
            background: rgba(251, 249, 245, 0.8);
            backdrop-filter: blur(20px);
        }
    </style>
</head>
<body class="text-on-surface">
    @include('components.navbar')

    <main class="max-w-screen-2xl mx-auto px-6 sm:px-8 md:px-12 py-8 md:py-16">
        @if(session('error'))
        <div class="mb-8 p-4 bg-error-container text-error rounded-xl font-medium text-sm flex items-center gap-3 border border-error/30 shadow-sm">
            <span class="material-symbols-outlined text-[22px]">error</span>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        <div class="flex flex-col md:grid md:grid-cols-[7fr_3fr] gap-16">
            
            <section class="space-y-16">
                
                <div>
                    <span class="font-label text-[11px] uppercase tracking-[0.15em] text-on-surface-variant font-semibold">Your Journey Begins Here</span>
                    <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight text-primary mt-4 mb-6 leading-tight">Select Your Sanctuary</h1>
                    <p class="text-on-surface-variant max-w-2xl leading-relaxed">Pilih tipe kamar yang Anda sukai terlebih dahulu, kemudian tentukan tanggal menginap pada kalender ketersediaan.</p>
                </div>

                <!-- Step 1: Room Grid (PILIH TIPE KAMAR TERLEBIH DAHULU) -->
                <div class="space-y-8" id="section-rooms">
                    <div class="flex items-center justify-between border-b border-outline-variant/15 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold text-sm">1</span>
                            <div>
                                <h2 class="text-lg sm:text-xl md:text-2xl font-bold tracking-tight text-primary">Pilih Tipe Kamar</h2>
                                <p class="text-xs text-on-surface-variant">Klik salah satu kamar di bawah untuk membuka pilihan tanggal pada kalender.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($rooms as $room)
                        @php
                            $isAvailable = $room->stock > 0;
                        @endphp
                        <!-- Card -->
                        <div id="room-card-{{ $room->id }}" 
                             class="group p-4 bg-surface-container-lowest rounded-2xl border-2 border-outline-variant/15 transition-all duration-300 {{ $isAvailable ? 'cursor-pointer room-card hover:border-primary/50 hover:shadow-lg' : 'opacity-50 cursor-not-allowed grayscale' }}" 
                             @if($isAvailable) onclick="selectRoom({{ $room->id }}, '{{ addslashes($room->name) }}', {{ $room->price }}, '{{ $room->image_url }}', this)" @endif>
                            <div class="image-container overflow-hidden rounded-xl relative aspect-[4/3] mb-5">
                                <img alt="{{ $room->name }}" class="object-cover w-full h-full transition-transform duration-700 {{ $isAvailable ? 'group-hover:scale-105' : '' }}" src="{{ $room->image_url }}"/>
                                @if(!$isAvailable)
                                <div class="sold-out-overlay absolute inset-0 bg-surface/60 flex items-center justify-center backdrop-blur-sm">
                                    <span class="bg-error text-on-error px-6 py-3 rounded-lg font-bold uppercase tracking-widest text-sm shadow-lg">Sold Out</span>
                                </div>
                                @endif
                                <div class="selected-badge hidden absolute top-3 right-3 bg-primary text-on-primary px-3 py-1.5 rounded-lg text-xs font-bold shadow-md flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">check_circle</span> Terpilih
                                </div>
                            </div>
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-xl font-bold {{ $isAvailable ? 'group-hover:text-primary transition-colors' : '' }}">{{ $room->name }}</h3>
                                <span class="text-base font-bold text-primary">Rp {{ number_format($room->price, 0, ',', '.') }}<span class="text-xs font-normal text-on-surface-variant">/malam</span></span>
                            </div>
                            <p class="text-on-surface-variant text-xs mb-4 leading-relaxed">Maksimal {{ $room->capacity }} tamu per unit kamar.</p>
                            <div class="flex justify-between items-center text-[10px] uppercase font-bold tracking-tighter text-on-surface-variant border-t border-outline-variant/10 pt-3">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">person</span> {{ $room->capacity }} Tamu</span>
                                <div class="status-container">
                                    @if($isAvailable)
                                        <span class="text-secondary font-semibold bg-secondary-container/40 px-2.5 py-1 rounded-full flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                            Tersedia {{ $room->stock }} Unit
                                        </span>
                                    @else
                                        <span class="text-error bg-error/10 px-2 py-1 rounded">Tidak Tersedia</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Step 2: Calendar Section (PILIH TANGGAL SETELAH TIPE KAMAR DIPILIH) -->
                <div class="space-y-6" id="section-calendar">
                    <div class="flex items-center justify-between border-b border-outline-variant/15 pb-4 px-2 sm:px-0">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-primary text-on-primary font-bold text-sm flex items-center justify-center shrink-0" id="step-calendar-num">2</span>
                            <div>
                                <h2 class="text-lg sm:text-xl md:text-2xl font-bold tracking-tight text-primary">Pilih Tanggal Menginap</h2>
                                <p class="text-xs text-on-surface-variant" id="calendar-instruction">Silakan pilih tanggal Check-in kemudian tanggal Check-out.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Disclaimer Box Ketika Kamar Belum Dipilih -->
                    <div id="calendar-disclaimer" class="p-5 bg-amber-50 border border-amber-200/80 rounded-2xl flex items-start gap-3 shadow-sm transition-all duration-300">
                        <span class="material-symbols-outlined text-amber-600 text-2xl shrink-0 mt-0.5">info</span>
                        <div>
                            <h4 class="font-bold text-amber-900 text-sm">Pilih Tipe Kamar Terlebih Dahulu</h4>
                            <p class="text-xs text-amber-800/90 mt-1 leading-relaxed">
                                Kalender terkunci sementara. Silakan pilih salah satu tipe kamar pada <strong>Langkah 1</strong> di atas untuk melihat ketersediaan tanggal secara akurat dan menentukan periode menginap Anda.
                            </p>
                        </div>
                    </div>

                    <!-- Calendar Container -->
                    <div id="calendar-wrapper" class="relative bg-surface-container-low p-4 md:p-10 rounded-2xl border border-outline-variant/20 transition-all duration-500 opacity-40 pointer-events-none select-none">
                        
                        <div class="flex justify-between items-center mb-6 md:mb-10">
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg md:text-xl font-bold tracking-tight text-primary" id="calendar-selected-room-label">Kalender Ketersediaan</h3>
                            </div>
                            <div class="flex items-center gap-2 md:gap-4">
                                <button type="button" onclick="changeMonth(-1)" class="p-2 hover:bg-surface-container-high rounded-full transition-colors"><span class="material-symbols-outlined">chevron_left</span></button>
                                <span id="calendar-month-year" class="font-semibold text-base md:text-lg py-2">October 2024</span>
                                <button type="button" onclick="changeMonth(1)" class="p-2 hover:bg-surface-container-high rounded-full transition-colors"><span class="material-symbols-outlined">chevron_right</span></button>
                            </div>
                        </div>

                        <!-- Legend Keterangan Warna Kalender -->
                        <div class="flex flex-wrap items-center gap-4 mb-6 text-xs text-on-surface-variant pb-4 border-b border-outline-variant/15">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3.5 h-3.5 rounded bg-surface-container-low border border-outline-variant/30"></span>
                                <span>Tersedia</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-3.5 h-3.5 rounded bg-[#1f201d] border border-black/40"></span>
                                <span>Penuh / Sold Out (Gelap)</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-3.5 h-3.5 rounded bg-primary"></span>
                                <span>Tanggal Terpilih</span>
                            </div>
                        </div>

                        <!-- Calendar Grid -->
                        <div class="overflow-x-auto">
                            <div id="calendar-grid" class="grid grid-cols-7 gap-px bg-outline-variant/15 min-w-[320px] rounded-xl overflow-hidden">
                                <!-- Rendered by JS -->
                            </div>
                        </div>
                    </div>
                </div>

            </section>
            
            <!-- Right Side: Sticky Panel -->
            <aside class="relative">
                <div class="sticky top-32 glass-panel p-8 rounded-2xl border border-outline-variant/20 shadow-2xl shadow-primary/5">
                    <h3 class="text-[11px] uppercase tracking-[0.2em] font-bold text-on-surface-variant mb-8 border-b border-outline-variant/15 pb-4">Ringkasan Reservasi</h3>
                    
                    <div class="space-y-8">
                        <!-- Room Details (Step 1) -->
                        <div>
                            <label class="block text-[10px] uppercase font-bold text-on-surface-variant mb-2">1. Kamar Pilihan</label>
                            <div class="flex items-center gap-4" id="selected-room-info" style="display: none;">
                                <div class="w-16 h-16 rounded-xl overflow-hidden shadow-sm">
                                    <img id="summary-image" class="w-full h-full object-cover" src=""/>
                                </div>
                                <div>
                                    <h4 id="summary-name" class="font-bold text-primary"></h4>
                                    <span id="summary-nights" class="text-xs text-on-surface-variant"></span>
                                </div>
                            </div>
                            <div id="no-room-selected" class="text-xs text-amber-800 bg-amber-50 p-3 rounded-xl border border-amber-200/60 font-medium">
                                Belum ada tipe kamar yang dipilih. Silakan pilih kamar terlebih dahulu.
                            </div>
                        </div>

                        <!-- Dates Selection (Step 2) -->
                        <div>
                            <label class="block text-[10px] uppercase font-bold text-on-surface-variant mb-2">2. Periode Menginap</label>
                            <div class="flex gap-4">
                                <div class="flex-1">
                                    <span class="block text-[9px] uppercase text-on-surface-variant font-bold mb-1">Check-in</span>
                                    <div class="bg-surface-container p-3 rounded-xl text-xs font-semibold text-primary" id="summary-checkin">-</div>
                                </div>
                                <div class="flex-1">
                                    <span class="block text-[9px] uppercase text-on-surface-variant font-bold mb-1">Check-out</span>
                                    <div class="bg-surface-container p-3 rounded-xl text-xs font-semibold text-primary" id="summary-checkout">-</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Price Breakdown -->
                        <div class="space-y-3 pt-6 border-t border-outline-variant/15" id="price-breakdown" style="display: none;">
                            <div class="flex justify-between text-xs">
                                <span class="text-on-surface-variant">Tarif per Malam</span>
                                <span class="font-medium" id="summary-rate"></span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-on-surface-variant">Pajak &amp; Layanan (10%)</span>
                                <span class="font-medium" id="summary-tax"></span>
                            </div>
                            <div class="flex justify-between text-lg font-bold pt-4 text-primary border-t border-outline-variant/10">
                                <span>Total Tagihan</span>
                                <span id="summary-total"></span>
                            </div>
                        </div>
                        
                        <!-- Form to submit to Booking -->
                        <form action="{{ route('booking.create') }}" method="GET" id="booking-form">
                            <input type="hidden" name="room_id" id="input-room-id">
                            <input type="hidden" name="checkin" id="input-checkin" value="">
                            <input type="hidden" name="checkout" id="input-checkout" value="">
                            
                            <button type="submit" id="continue-btn" disabled 
                                class="block w-full mt-6 bg-gradient-to-r from-primary to-primary-container text-on-primary py-4 rounded-xl font-bold tracking-tight transition-all shadow-lg shadow-primary/10 opacity-50 cursor-not-allowed text-center text-sm">
                                Lanjutkan Pemesanan
                            </button>
                        </form>
                        <p class="text-center mt-2 text-[10px] text-on-surface-variant uppercase tracking-wider">Garansi reservasi resmi The Sanctuary</p>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <script>
        try {
            let bookedDatesPerRoom = {!! json_encode($bookedDatesPerRoom ?? []) !!};
            let dailyUsage = {!! json_encode($dailyUsage ?? []) !!};
            let roomsData = {!! json_encode($rooms->mapWithKeys(function ($room) {
                return [$room->id => [
                    'id' => $room->id,
                    'name' => $room->name,
                    'price' => $room->price,
                    'image_url' => $room->image_url,
                    'stock' => $room->stock,
                ]];
            })) !!};
            
            let selectedRoomId = null;
            let selectedRoomPrice = 0;
            let selectedRoomName = '';

            let checkinDate = null;
            let checkoutDate = null;
            let nights = 0;

            let today = new Date();
            today.setHours(0, 0, 0, 0);

            let currentMonth = today.getMonth();
            let currentYear = today.getFullYear();
            let selectionStep = 0; // 0 = ready for checkin, 1 = ready for checkout

            // Pre-fill tanggal dari parameter URL beranda (?checkin=...&checkout=...)
            (function initDatesFromQuery() {
                const params = new URLSearchParams(window.location.search);
                const ciParam = params.get('checkin');
                const coParam = params.get('checkout');
                if (ciParam && coParam) {
                    const ciParts = ciParam.split('-').map(Number);
                    const coParts = coParam.split('-').map(Number);
                    if (ciParts.length === 3 && coParts.length === 3) {
                        const ci = new Date(ciParts[0], ciParts[1] - 1, ciParts[2]);
                        const co = new Date(coParts[0], coParts[1] - 1, coParts[2]);
                        ci.setHours(0, 0, 0, 0);
                        co.setHours(0, 0, 0, 0);
                        if (!isNaN(ci.getTime()) && !isNaN(co.getTime()) && ci >= today && co > ci) {
                            checkinDate = ci;
                            checkoutDate = co;
                            currentMonth = ci.getMonth();
                            currentYear = ci.getFullYear();
                        }
                    }
                }
            })();

            function formatDisplayDate(d) {
                if (!d) return "-";
                const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                return `${months[d.getMonth()]} ${String(d.getDate()).padStart(2, '0')}, ${d.getFullYear()}`;
            }

            function formatDateInput(d) {
                if (!d) return "";
                return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
            }

            function formatRupiah(amount) {
                return "Rp " + amount.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
            }

            function updateNightsAndPrice() {
                if (checkinDate) {
                    document.getElementById('summary-checkin').innerText = formatDisplayDate(checkinDate);
                    document.getElementById('input-checkin').value = formatDateInput(checkinDate);
                } else {
                    document.getElementById('summary-checkin').innerText = "-";
                    document.getElementById('input-checkin').value = "";
                }

                if (checkoutDate) {
                    document.getElementById('summary-checkout').innerText = formatDisplayDate(checkoutDate);
                    document.getElementById('input-checkout').value = formatDateInput(checkoutDate);
                } else {
                    document.getElementById('summary-checkout').innerText = "-";
                    document.getElementById('input-checkout').value = "";
                }

                const btn = document.getElementById('continue-btn');

                if (checkinDate && checkoutDate && selectedRoomId) {
                    nights = Math.ceil(Math.abs(checkoutDate - checkinDate) / (1000 * 60 * 60 * 24)) || 1;
                    
                    if (selectedRoomPrice > 0) {
                        const subtotal = selectedRoomPrice * nights;
                        const tax = subtotal * 0.10;
                        const total = subtotal + tax;

                        document.getElementById('summary-nights').innerText = `${nights} Malam menginap`;
                        document.getElementById('summary-rate').innerText = formatRupiah(selectedRoomPrice);
                        document.getElementById('summary-tax').innerText = formatRupiah(tax);
                        document.getElementById('summary-total').innerText = formatRupiah(total);
                        document.getElementById('price-breakdown').style.display = 'block';
                    }

                    btn.disabled = false;
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                    btn.classList.add('hover:opacity-90', 'active:scale-[0.98]');
                } else {
                    document.getElementById('price-breakdown').style.display = 'none';
                    btn.disabled = true;
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                    btn.classList.remove('hover:opacity-90', 'active:scale-[0.98]');
                }
            }

            window.changeMonth = function(delta) {
                currentMonth += delta;
                if (currentMonth > 11) {
                    currentMonth = 0;
                    currentYear++;
                } else if (currentMonth < 0) {
                    currentMonth = 11;
                    currentYear--;
                }
                renderCalendar();
            };

            window.selectRoom = function(id, name, price, imageUrl, element) {
                selectedRoomId = id;
                selectedRoomPrice = price;
                selectedRoomName = name;

                document.getElementById('no-room-selected').style.display = 'none';
                document.getElementById('selected-room-info').style.display = 'flex';
                document.getElementById('summary-image').src = imageUrl;
                document.getElementById('summary-name').innerText = name;
                document.getElementById('summary-nights').innerText = 'Pilih tanggal di kalender';
                document.getElementById('input-room-id').value = id;

                // Highlight card yang dipilih
                document.querySelectorAll('.room-card').forEach(card => {
                    card.classList.remove('ring-4', 'ring-primary', 'border-primary', 'bg-primary/5');
                    const badge = card.querySelector('.selected-badge');
                    if (badge) badge.classList.add('hidden');
                });

                if (element) {
                    element.classList.add('ring-4', 'ring-primary', 'border-primary', 'bg-primary/5');
                    const badge = element.querySelector('.selected-badge');
                    if (badge) badge.classList.remove('hidden');
                }

                // Aktifkan kalender & sembunyikan disclaimer
                const disclaimer = document.getElementById('calendar-disclaimer');
                const wrapper = document.getElementById('calendar-wrapper');
                const stepNum = document.getElementById('step-calendar-num');

                disclaimer.classList.add('hidden');
                wrapper.classList.remove('opacity-40', 'pointer-events-none', 'select-none');
                stepNum.classList.remove('bg-surface-container-highest');
                stepNum.classList.add('bg-primary', 'text-on-primary');

                document.getElementById('calendar-selected-room-label').innerText = `Kalender Ketersediaan: ${name}`;
                document.getElementById('calendar-instruction').innerText = "Klik tanggal check-in, lalu klik tanggal check-out yang Anda inginkan.";

                // Reset tanggal jika tanggal yang sebelumnya dipilih ternyata penuh untuk tipe kamar ini
                if (checkinDate && checkoutDate) {
                    let hasBookedNight = false;
                    for (let d = new Date(checkinDate.getTime()); d < checkoutDate.getTime(); d.setDate(d.getDate() + 1)) {
                        let dateStr = formatDateInput(d);
                        if (isDateFullyBooked(id, dateStr)) {
                            hasBookedNight = true;
                            break;
                        }
                    }
                    if (hasBookedNight) {
                        checkinDate = null;
                        checkoutDate = null;
                        selectionStep = 0;
                    }
                }

                updateNightsAndPrice();
                renderCalendar();

                // Smooth scroll ke kalender
                document.getElementById('section-calendar').scrollIntoView({ behavior: 'smooth', block: 'start' });
            };

            function isDateFullyBooked(roomId, dateStr) {
                if (!roomId || !roomsData[roomId]) return false;
                const totalStock = roomsData[roomId].stock;
                const usage = (dailyUsage[roomId] && dailyUsage[roomId][dateStr]) ? dailyUsage[roomId][dateStr] : 0;
                return usage >= totalStock;
            }

            window.handleDateClick = function(timeMs) {
                if (!selectedRoomId) {
                    alert("Silakan pilih tipe kamar terlebih dahulu sebelum memilih tanggal menginap.");
                    document.getElementById('section-rooms').scrollIntoView({ behavior: 'smooth' });
                    return;
                }

                const todayMs = today.getTime();
                if (timeMs < todayMs) return;

                const dateObj = new Date(timeMs);
                const dateStr = formatDateInput(dateObj);

                // Jika tanggal checkin yang diklik sudah penuh/gelap, tidak bisa dipilih sebagai checkin
                if (selectionStep === 0 && isDateFullyBooked(selectedRoomId, dateStr)) {
                    alert("Maaf, tipe kamar ini sudah penuh pada tanggal tersebut. Silakan pilih tanggal yang tersedia.");
                    return;
                }

                if (selectionStep === 0 || (selectionStep === 1 && timeMs <= checkinDate.getTime())) {
                    checkinDate = dateObj;
                    checkoutDate = null;
                    selectionStep = 1;
                    document.getElementById('calendar-instruction').innerText = "Sekarang klik tanggal Check-out Anda.";
                } else if (selectionStep === 1) {
                    // Validasi apakah dalam rentang checkin sampai checkout ada hari yang fully booked
                    let hasOverlapWithSoldOut = false;
                    for (let d = new Date(checkinDate.getTime()); d.getTime() < timeMs; d.setDate(d.getDate() + 1)) {
                        let dStr = formatDateInput(d);
                        if (isDateFullyBooked(selectedRoomId, dStr)) {
                            hasOverlapWithSoldOut = true;
                            break;
                        }
                    }

                    if (hasOverlapWithSoldOut) {
                        alert("Rentang tanggal yang Anda pilih melewati hari yang sudah penuh (Sold Out). Silakan tentukan tanggal checkout sebelum hari yang penuh.");
                        return;
                    }

                    checkoutDate = dateObj;
                    selectionStep = 0;
                    document.getElementById('calendar-instruction').innerText = "Tanggal berhasil dipilih. Klik 'Lanjutkan Pemesanan' di panel ringkasan.";
                }

                updateNightsAndPrice();
                renderCalendar();
            };

            function renderCalendar() {
                const grid = document.getElementById('calendar-grid');
                grid.innerHTML = '';
                
                const monthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                document.getElementById('calendar-month-year').innerText = `${monthNames[currentMonth]} ${currentYear}`;

                const days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
                days.forEach(day => {
                    grid.insertAdjacentHTML('beforeend', `<div class="bg-surface-container-low py-3 text-center font-label text-[10px] uppercase tracking-widest text-on-surface-variant font-bold">${day}</div>`);
                });

                const firstDay = new Date(currentYear, currentMonth, 1).getDay();
                const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
                const prevMonthDays = new Date(currentYear, currentMonth, 0).getDate();

                for (let i = 0; i < firstDay; i++) {
                    grid.insertAdjacentHTML('beforeend', `<div class="bg-surface-container-low/50 h-20 p-2 opacity-25 text-on-surface-variant cursor-not-allowed"></div>`);
                }

                for (let i = 1; i <= daysInMonth; i++) {
                    const dateObj = new Date(currentYear, currentMonth, i);
                    const time = dateObj.getTime();
                    const dateStr = formatDateInput(dateObj);

                    let isCheckin = checkinDate && time === checkinDate.getTime();
                    let isCheckout = checkoutDate && time === checkoutDate.getTime();
                    let isInRange = checkinDate && checkoutDate && time > checkinDate.getTime() && time < checkoutDate.getTime();
                    
                    const isPastDate = time < today.getTime();
                    const isFullyBooked = selectedRoomId ? isDateFullyBooked(selectedRoomId, dateStr) : false;

                    let cellClass = "";
                    let innerHtml = `<span class="text-xs font-bold">${i}</span>`;

                    if (isPastDate) {
                        cellClass = "bg-surface-container-low h-20 p-2 opacity-30 text-on-surface-variant cursor-not-allowed";
                        grid.insertAdjacentHTML('beforeend', `<div class="${cellClass}">${innerHtml}</div>`);
                    } else if (isFullyBooked) {
                        // TAMPILAN GELAP UNTUK HARI YANG TIDAK TERSEDIA (SOLD OUT)
                        cellClass = "bg-[#1f201d] text-white/50 h-20 p-2 flex flex-col justify-between cursor-not-allowed border border-black/30 transition-all select-none";
                        innerHtml = `
                            <div class="flex justify-between items-start">
                                <span class="text-xs font-bold line-through text-white/40">${i}</span>
                                <span class="material-symbols-outlined text-[13px] text-amber-500/80">block</span>
                            </div>
                            <span class="text-[9px] font-extrabold uppercase tracking-wider text-amber-400/90 bg-black/40 px-1 py-0.5 rounded text-center">Penuh</span>
                        `;
                        grid.insertAdjacentHTML('beforeend', `<div class="${cellClass}" title="Tipe kamar ini sudah penuh pada tanggal ${dateStr}">${innerHtml}</div>`);
                    } else {
                        // TANGGAL TERSEDIA
                        if (isCheckin) {
                            cellClass = "bg-primary text-on-primary h-20 p-2 rounded-l-xl flex flex-col justify-between cursor-pointer shadow-md";
                            innerHtml = `<span class="text-xs font-bold">${i}</span><span class="text-[9px] uppercase tracking-tighter bg-on-primary/20 px-1 rounded text-center">Check-in</span>`;
                        } else if (isCheckout) {
                            cellClass = "bg-primary text-on-primary h-20 p-2 rounded-r-xl flex flex-col justify-between items-end cursor-pointer shadow-md";
                            innerHtml = `<span class="text-xs font-bold">${i}</span><span class="text-[9px] uppercase tracking-tighter bg-on-primary/20 px-1 rounded text-center">Check-out</span>`;
                        } else if (isInRange) {
                            cellClass = "bg-primary/85 text-on-primary h-20 p-2 flex items-center justify-center cursor-pointer";
                        } else {
                            cellClass = "bg-surface-container-lowest h-20 p-2 hover:bg-surface-container-high transition-colors cursor-pointer text-on-surface flex flex-col justify-between";
                            innerHtml = `
                                <span class="text-xs font-bold">${i}</span>
                                <span class="text-[8px] text-secondary font-bold uppercase tracking-tight">Tersedia</span>
                            `;
                        }
                        grid.insertAdjacentHTML('beforeend', `<div class="${cellClass}" onclick="handleDateClick(${time})">${innerHtml}</div>`);
                    }
                }

                const totalCells = firstDay + daysInMonth;
                const remaining = (7 - (totalCells % 7)) % 7;
                for (let i = 1; i <= remaining; i++) {
                    grid.insertAdjacentHTML('beforeend', `<div class="bg-surface-container-low/50 h-20 p-2 opacity-25 text-on-surface-variant cursor-not-allowed"></div>`);
                }
            }

            // Inisialisasi awal
            updateNightsAndPrice();
            renderCalendar();
            
        } catch (error) {
            console.error("Calendar Initialization Error:", error);
            alert("Terjadi kesalahan sistem saat memuat kalender. " + error.message);
        }
    </script>

    <x-footer />
</body>
</html>
