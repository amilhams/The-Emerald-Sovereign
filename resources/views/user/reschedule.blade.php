@extends('layouts.home')

@section('title', 'Perubahan Jadwal Menginap - The Emerald Sovereign')

@section('content')
<div class="flex-grow container mx-auto px-4 md:px-6 py-12 max-w-4xl">
    <!-- Header Section -->
    <header class="mb-10 text-left border-b border-outline-variant/15 pb-6">
        <h1 class="font-headline text-3xl md:text-4xl font-extrabold tracking-tight text-primary mb-2">
            Perubahan Jadwal Menginap
        </h1>
        <p class="text-on-surface-variant text-sm md:text-base max-w-2xl">
            Sesuaikan periode peristirahatan Anda di The Emerald Sovereign dengan kepastian ketersediaan dan garansi transparansi penyesuaian tarif reservasi.
        </p>
    </header>

    @if(session('error'))
        <div class="mb-6 p-4 bg-error-container text-on-error-container rounded-xl flex items-center gap-3 text-sm">
            <span class="material-symbols-outlined">error</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Stepper Progress Bar (Desain seragam dengan halaman Booking Status & Refund) -->
    <div class="px-6 md:px-10 py-8 bg-surface-container-low rounded-2xl border border-outline-variant/20 mb-10 overflow-hidden shadow-sm">
        <div class="relative max-w-3xl mx-auto">
            <!-- Baris Garis Background -->
            <div class="absolute top-5 left-4 right-4 h-1.5 bg-outline-variant/30 rounded-full"></div>
            <!-- Baris Garis Progress Berjalan (Langkah 1 selesai ke Langkah 2 aktif ~35%) -->
            <div class="absolute top-5 left-4 h-1.5 bg-primary rounded-full transition-all duration-700" style="width: calc(35% - 1rem)"></div>

            <div class="relative flex justify-between">
                <!-- Step 1: Validasi Ketentuan H-5 (Lolos) -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center z-10 shadow-lg">
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check</span>
                    </div>
                    <span class="mt-3 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Langkah 1 • Lolos</span>
                    <span class="font-headline text-[11px] md:text-xs font-extrabold text-primary">Validasi Ketentuan H-5</span>
                </div>

                <!-- Step 2: Jadwal Baru & Kamar (Aktif) -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-10 h-10 rounded-full bg-primary text-on-primary ring-4 ring-primary/20 flex items-center justify-center z-10 shadow-lg font-bold text-xs">
                        02
                    </div>
                    <span class="mt-3 text-[10px] font-bold uppercase tracking-wider text-primary">Langkah 2 • Aktif</span>
                    <span class="font-headline text-[11px] md:text-xs font-extrabold text-primary">Jadwal Reschedule</span>
                </div>

                <!-- Step 3: Validasi Sistem -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-10 h-10 rounded-full bg-surface-container-highest border-2 border-outline-variant text-on-surface-variant flex items-center justify-center z-10 font-bold text-xs">
                        03
                    </div>
                    <span class="mt-3 text-[10px] font-semibold uppercase tracking-wider text-on-surface-variant/70">Langkah 3</span>
                    <span class="font-headline text-[11px] md:text-xs font-semibold text-on-surface-variant">Validasi Sistem</span>
                </div>

                <!-- Step 4: E-Voucher Baru Terbit -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-10 h-10 rounded-full bg-surface-container-highest border-2 border-outline-variant text-on-surface-variant flex items-center justify-center z-10 font-bold text-xs">
                        04
                    </div>
                    <span class="mt-3 text-[10px] font-semibold uppercase tracking-wider text-on-surface-variant/70">Langkah 4</span>
                    <span class="font-headline text-[11px] md:text-xs font-semibold text-on-surface-variant"> Reservasi Baru Berhasil Dibuat<span class="font-bold text-error-container text-sm"></></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Box Jadwal Menginap Awal (Baseline) -->
    <div class="bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/20 shadow-sm mb-8">
        <div class="flex justify-between items-center mb-4">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">calendar_month</span>
                <span class="text-xs font-bold uppercase tracking-widest text-primary">Tanggal Reservasi Awal</span>
            </div>
            <span class="px-2.5 py-1 bg-surface-container-high text-primary font-mono text-xs font-bold rounded-md">
                Tercatat
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-surface-container-low/60 rounded-xl border border-outline-variant/15 text-xs">
            <div>
                <span class="text-[10px] uppercase font-bold tracking-wider text-on-surface-variant block mb-1">Periode Menginap</span>
                <span class="font-bold text-on-surface text-sm">
                    {{ \Carbon\Carbon::parse($booking->check_in)->format('d') }} - {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                </span>
                <span class="block text-[11px] text-on-surface-variant mt-0.5 font-medium">
                    {{ $dateRange['original_nights'] }} Malam
                </span>
            </div>
            <div>
                <span class="text-[10px] uppercase font-bold tracking-wider text-on-surface-variant block mb-1">Tipe Unit Sanctum</span>
                <span class="font-bold text-on-surface text-sm">
                    {{ $booking->room->roomType->name ?? $booking->room->name ?? 'Sanctum Suite' }}
                </span>
                <span class="block text-[11px] text-on-surface-variant mt-0.5 font-medium">
                    Unit #{{ $booking->room->room_number ?? '-' }} • Flat Rate
                </span>
            </div>
            <div>
                <span class="text-[10px] uppercase font-bold tracking-wider text-on-surface-variant block mb-1">Total Nilai Reservasi</span>
                <span class="font-bold text-primary text-sm">
                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                </span>
                <span class="block text-[11px] text-secondary font-bold mt-0.5">
                    Lunas Terbayar
                </span>
            </div>
        </div>
    </div>

    <!-- Form Reschedule -->
    <form action="{{ route('booking.reschedule.submit', $booking->booking_code) }}" method="POST">
        @csrf
        <input type="hidden" name="new_check_in" id="input-new-checkin" value="">

        <!-- Box Tentukan Jadwal Menginap Baru dengan Model Kalender Rooms -->
        <div class="bg-surface-container-lowest rounded-2xl p-6 md:p-8 border border-outline-variant/20 shadow-sm mb-8 space-y-6">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2">
                <div>
                    <h2 class="font-headline text-lg md:text-xl font-bold text-primary">Tentukan Jadwal Menginap Baru</h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">
                        Pilih tanggal check-in baru pada kalender (Maksimal H+30 dari tanggal kedatangan awal: s/d {{ \Carbon\Carbon::parse($dateRange['max_date'])->format('d M Y') }}).
                    </p>
                </div>
            </div>

            <!-- Kalender Model Rooms (Kesesuaian Tampilan & Ukuran dengan Halaman Rooms) -->
            <div class="bg-surface-container-low p-4 md:p-6 rounded-2xl border border-outline-variant/20">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-base md:text-lg font-bold tracking-tight text-primary">Availability Calendar</h3>
                    <div class="flex gap-2 items-center">
                        <button type="button" onclick="changeMonth(-1)" class="p-2 hover:bg-surface-container-high rounded-full transition-colors flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                        </button>
                        <span id="calendar-month-year" class="font-semibold text-sm md:text-base py-1 px-3 text-on-surface">Bulan Tahun</span>
                        <button type="button" onclick="changeMonth(1)" class="p-2 hover:bg-surface-container-high rounded-full transition-colors flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                        </button>
                    </div>
                </div>

                <!-- Calendar Grid Sesuai Ukuran Halaman Rooms -->
                <div class="overflow-x-auto">
                    <div id="calendar-grid" class="grid grid-cols-7 gap-px bg-outline-variant/15 min-w-[320px] rounded-xl overflow-hidden shadow-inner">
                        <!-- Rendered by JS -->
                    </div>
                </div>
            </div>

            <!-- Tampilan Ringkasan Tanggal Baru -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div class="p-4 bg-surface-container-low rounded-xl border border-outline-variant/20">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-on-surface-variant block mb-1">Tanggal Check-In Baru</span>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">login</span>
                        <span id="display-new-checkin" class="font-bold text-on-surface text-sm">Pilih di kalender</span>
                    </div>
                    <span class="text-[10px] text-on-surface-variant block mt-1">Waktu check-in standar: 14:00 WIB</span>
                </div>
                <div class="p-4 bg-surface-container-low rounded-xl border border-outline-variant/20">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-on-surface-variant block mb-1">Tanggal Check-Out Baru (Otomatis)</span>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">logout</span>
                        <span id="display-new-checkout" class="font-bold text-on-surface text-sm">Terkunci otomatis ({{ $dateRange['original_nights'] }} Malam)</span>
                    </div>
                    <span class="text-[10px] text-on-surface-variant block mt-1">Waktu check-out standar: 12:00 WIB</span>
                </div>
            </div>

            <!-- Box Status Ketersediaan Kamar -->
            <div id="availability-status-box" class="p-4 rounded-xl border text-xs flex items-center gap-3 transition-all bg-surface-container-low border-outline-variant/30">
                <span id="availability-icon" class="material-symbols-outlined text-[20px] text-primary">info</span>
                <span id="availability-message" class="text-on-surface-variant">Silakan pilih tanggal check-in baru di atas untuk memeriksa alokasi ketersediaan kamar.</span>
            </div>
        </div>

        <!-- Box Alasan Pengajuan & Validasi Tambahan -->
        <div class="bg-surface-container-lowest rounded-2xl p-6 md:p-8 border border-outline-variant/20 shadow-sm mb-8 space-y-5">
            <div>
                <h2 class="font-headline text-lg font-bold text-primary">Formulir Konfirmasi Reschedule</h2>
            </div>

            <!-- Pilihan Alasan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-on-surface mb-2">
                    Alasan Perubahan Jadwal *
                </label>
                <select name="reason" id="reschedule-reason-select" required onchange="toggleConciergeNotes()"
                    class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-4 py-3 text-sm font-medium text-on-surface focus:ring-2 focus:ring-primary/20 focus:outline-none transition-all">
                    <option value="" disabled {{ old('reason') ? '' : 'selected' }}>Pilih Alasan Perubahan Jadwal...</option>
                    <option value="Penyesuaian Jadwal Penerbangan / Maskapai" {{ old('reason') === 'Penyesuaian Jadwal Penerbangan / Maskapai' ? 'selected' : '' }}>Penyesuaian Jadwal Penerbangan / Maskapai</option>
                    <option value="Urusan Pekerjaan Mendadak" {{ old('reason') === 'Urusan Pekerjaan Mendadak' ? 'selected' : '' }}>Urusan Pekerjaan Mendadak</option>
                    <option value="Kondisi Kesehatan / Medis Tamu" {{ old('reason') === 'Kondisi Kesehatan / Medis Tamu' ? 'selected' : '' }}>Kondisi Kesehatan / Medis Tamu</option>
                    <option value="Perubahan Rencana Liburan Keluarga" {{ old('reason') === 'Perubahan Rencana Liburan Keluarga' ? 'selected' : '' }}>Perubahan Rencana Liburan Keluarga</option>
                    <option value="Alasan Lainnya" {{ old('reason') === 'Alasan Lainnya' ? 'selected' : '' }}>Alasan Lainnya</option>
                </select>
            </div>

            <!-- Box Catatan Tambahan untuk Concierge: Muncul ketika user sudah memilih alasan -->
            <div id="concierge-notes-wrapper" class="hidden transition-all duration-300 space-y-2 pt-2 border-t border-outline-variant/15">
                <label class="block text-xs font-bold uppercase tracking-wider text-on-surface">
                    Catatan Tambahan untuk Concierge (Opsional)
                </label>
                <textarea name="notes" rows="3"
                    placeholder="Tuliskan preferensi lantai, estimasi jam kedatangan, atau permintaan khusus..."
                    class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-4 py-3 text-sm text-on-surface focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('notes') }}</textarea>
            </div>

            <div>
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="agree_terms" id="agree-terms-reschedule" value="1" required
                        class="mt-1 rounded text-primary focus:ring-primary/30 border-outline-variant cursor-pointer"
                        onchange="updateSubmitButtonState()"/>
                    <span class="text-xs text-on-surface-variant leading-relaxed">
                        Saya mengonfirmasi data permohonan di atas sudah akurat dan menyetujui ketentuan bahwa perubahan jadwal hanya dapat dilakukan 1 (satu) kali. Saya memahami reservasi baru akan langsung diperbarui secara otomatis sesuai ketersediaan unit.
                    </span>
                </label>
            </div>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-outline-variant/15">
                <button type="submit" id="btn-submit-reschedule" disabled
                    class="bg-primary text-on-primary px-8 py-3.5 rounded-xl font-bold text-sm flex items-center justify-center gap-2 hover:opacity-90 transition-opacity shadow-md disabled:opacity-50 disabled:cursor-not-allowed">
                    Kirim Pengajuan Reschedule
                </button>
                <a href="{{ route('booking.status', $booking->booking_code) }}"
                    class="bg-surface-container-low text-on-surface px-5 py-3.5 rounded-xl font-semibold text-xs uppercase tracking-wider flex items-center justify-center hover:bg-surface-container transition-colors">
                    Kembali ke Ringkasan Reservasi
                </a>
            </div>
        </div>
    </form>
</div>

<script>
    const nights = {{ $dateRange['original_nights'] }};
    const minDateStr = "{{ $dateRange['min_date'] }}";
    const maxDateStr = "{{ $dateRange['max_date'] }}";
    const bookingCode = "{{ $booking->booking_code }}";

    const minDate = new Date(minDateStr + "T00:00:00");
    const maxDate = new Date(maxDateStr + "T23:59:59");

    let selectedCheckIn = null;
    let selectedCheckOut = null;

    let viewDate = new Date(minDate.getTime());
    let currentMonth = viewDate.getMonth();
    let currentYear = viewDate.getFullYear();

    const monthNames = [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];

    const dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    function changeMonth(direction) {
        currentMonth += direction;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        } else if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar();
    }

    function formatDate(d) {
        return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    }

    function formatDisplayDate(d) {
        return `${String(d.getDate()).padStart(2, '0')} ${monthNames[d.getMonth()]} ${d.getFullYear()}`;
    }

    function renderCalendar() {
        const grid = document.getElementById('calendar-grid');
        grid.innerHTML = '';
        document.getElementById('calendar-month-year').innerText = `${monthNames[currentMonth]} ${currentYear}`;

        // Days Header (Model Rooms Page)
        dayNames.forEach(day => {
            grid.insertAdjacentHTML('beforeend', `
                <div class="bg-surface-container-low py-3 md:py-4 text-center font-label text-[10px] md:text-xs uppercase tracking-widest text-on-surface-variant font-bold select-none">
                    ${day}
                </div>
            `);
        });

        const firstDay = new Date(currentYear, currentMonth, 1).getDay();
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
        const prevMonthDays = new Date(currentYear, currentMonth, 0).getDate();

        // Padding Hari Bulan Sebelumnya (H-24 p-3 sesuai rooms page)
        for (let i = firstDay - 1; i >= 0; i--) {
            grid.insertAdjacentHTML('beforeend', `
                <div class="bg-surface-container-low h-20 md:h-24 p-2 md:p-3 opacity-30 text-on-surface-variant cursor-not-allowed select-none text-xs font-semibold flex flex-col justify-start">
                    <span class="text-xs md:text-sm font-bold">${prevMonthDays - i}</span>
                </div>
            `);
        }

        // Tanggal Bulan Berjalan
        for (let i = 1; i <= daysInMonth; i++) {
            const dateObj = new Date(currentYear, currentMonth, i, 0, 0, 0);
            const dateStr = formatDate(dateObj);
            const isOutOfRange = dateObj < minDate || dateObj > maxDate;

            let isCheckIn = selectedCheckIn && formatDate(selectedCheckIn) === dateStr;
            let isCheckOut = selectedCheckOut && formatDate(selectedCheckOut) === dateStr;
            let isInRange = selectedCheckIn && selectedCheckOut && dateObj > selectedCheckIn && dateObj < selectedCheckOut;

            if (isOutOfRange) {
                grid.insertAdjacentHTML('beforeend', `
                    <div class="bg-surface-container-low h-20 md:h-24 p-2 md:p-3 opacity-30 text-on-surface-variant cursor-not-allowed select-none flex flex-col justify-start">
                        <span class="text-xs md:text-sm font-bold">${i}</span>
                    </div>
                `);
            } else if (isCheckIn) {
                grid.insertAdjacentHTML('beforeend', `
                    <div onclick="handleSelectDate('${dateStr}')" 
                        class="bg-primary text-on-primary h-20 md:h-24 p-2 md:p-3 rounded-l-lg flex flex-col justify-between cursor-pointer shadow-md select-none transition-all hover:opacity-95">
                        <span class="text-xs md:text-sm font-bold">${i}</span>
                        <span class="text-[9px] uppercase tracking-tighter font-extrabold bg-white/20 px-1 py-0.5 rounded text-center">Check-in</span>
                    </div>
                `);
            } else if (isCheckOut) {
                grid.insertAdjacentHTML('beforeend', `
                    <div onclick="handleSelectDate('${dateStr}')" 
                        class="bg-primary text-on-primary h-20 md:h-24 p-2 md:p-3 rounded-r-lg flex flex-col justify-between items-end cursor-pointer shadow-md select-none transition-all hover:opacity-95">
                        <span class="text-xs md:text-sm font-bold">${i}</span>
                        <span class="text-[9px] uppercase tracking-tighter font-extrabold bg-white/20 px-1 py-0.5 rounded text-center">Check-out</span>
                    </div>
                `);
            } else if (isInRange) {
                grid.insertAdjacentHTML('beforeend', `
                    <div onclick="handleSelectDate('${dateStr}')" 
                        class="bg-primary/80 text-on-primary h-20 md:h-24 p-2 md:p-3 flex items-center justify-center cursor-pointer select-none transition-all hover:bg-primary/90">
                        <span class="text-xs md:text-sm font-bold">${i}</span>
                    </div>
                `);
            } else {
                grid.insertAdjacentHTML('beforeend', `
                    <div onclick="handleSelectDate('${dateStr}')" 
                        class="bg-surface-container-lowest h-20 md:h-24 p-2 md:p-3 hover:bg-surface-container-high transition-colors cursor-pointer text-on-surface select-none flex flex-col justify-start">
                        <span class="text-xs md:text-sm font-bold text-on-surface">${i}</span>
                    </div>
                `);
            }
        }

        // Padding Hari Bulan Berikutnya
        const totalCells = firstDay + daysInMonth;
        const remaining = (7 - (totalCells % 7)) % 7;
        for (let i = 1; i <= remaining; i++) {
            grid.insertAdjacentHTML('beforeend', `
                <div class="bg-surface-container-low h-20 md:h-24 p-2 md:p-3 opacity-30 text-on-surface-variant cursor-not-allowed select-none flex flex-col justify-start">
                    <span class="text-xs md:text-sm font-bold">${i}</span>
                </div>
            `);
        }
    }

    let isRoomAvailable = false;

    function updateSubmitButtonState() {
        const submitBtn = document.getElementById('btn-submit-reschedule');
        const agreeCheckbox = document.getElementById('agree-terms-reschedule');
        if (submitBtn && agreeCheckbox) {
            submitBtn.disabled = !(isRoomAvailable && agreeCheckbox.checked);
        }
    }

    async function handleSelectDate(dateStr) {
        selectedCheckIn = new Date(dateStr + "T00:00:00");
        selectedCheckOut = new Date(selectedCheckIn.getTime() + (nights * 24 * 60 * 60 * 1000));

        document.getElementById('input-new-checkin').value = dateStr;
        document.getElementById('display-new-checkin').innerText = formatDisplayDate(selectedCheckIn);
        document.getElementById('display-new-checkout').innerText = formatDisplayDate(selectedCheckOut);

        isRoomAvailable = false;
        updateSubmitButtonState();

        renderCalendar();
        await checkAvailability(dateStr);
    }

    async function checkAvailability(dateStr) {
        const box = document.getElementById('availability-status-box');
        const icon = document.getElementById('availability-icon');
        const message = document.getElementById('availability-message');

        box.className = "p-4 rounded-xl border text-xs flex items-center gap-3 transition-all bg-surface-container-low border-outline-variant/30";
        icon.innerText = "sync";
        icon.className = "material-symbols-outlined text-[20px] text-primary animate-spin";
        message.innerText = "Memeriksa ketersediaan unit kamar...";
        
        isRoomAvailable = false;
        updateSubmitButtonState();

        try {
            const response = await fetch(`/booking/reschedule/${bookingCode}/check?check_in=${dateStr}`);
            const data = await response.json();

            if (data.available) {
                box.className = "p-4 rounded-xl border text-xs flex items-center gap-3 transition-all bg-secondary-container/20 border-secondary/40 text-on-secondary-container";
                icon.innerText = "check_circle";
                icon.className = "material-symbols-outlined text-[20px] text-secondary";
                message.innerHTML = `<strong>Kamar Tersedia pada Tanggal yang Dipilih:</strong> Database menunjukkan alokasi suite kosong tersedia untuk durasi ${nights} Malam (${formatDisplayDate(selectedCheckIn)} – ${formatDisplayDate(selectedCheckOut)}).`;
                isRoomAvailable = true;
                updateSubmitButtonState();
            } else {
                box.className = "p-4 rounded-xl border text-xs flex items-center gap-3 transition-all bg-error-container/20 border-error/40 text-on-error-container";
                icon.innerText = "cancel";
                icon.className = "material-symbols-outlined text-[20px] text-error";
                message.innerHTML = `<strong>Kamar Tidak Tersedia:</strong> ${data.message || 'Semua unit kamar tipe ini sudah penuh pada tanggal tersebut. Silakan pilih tanggal lain.'}`;
                isRoomAvailable = false;
                updateSubmitButtonState();
            }
        } catch (error) {
            box.className = "p-4 rounded-xl border text-xs flex items-center gap-3 transition-all bg-error-container/20 border-error/40 text-on-error-container";
            icon.innerText = "error";
            icon.className = "material-symbols-outlined text-[20px] text-error";
            message.innerText = "Gagal menghubungkan ke server validasi ketersediaan.";
            isRoomAvailable = false;
            updateSubmitButtonState();
        }
    }

    function toggleConciergeNotes() {
        const reasonSelect = document.getElementById('reschedule-reason-select');
        const notesWrapper = document.getElementById('concierge-notes-wrapper');
        if (reasonSelect && notesWrapper) {
            if (reasonSelect.value && reasonSelect.value.trim() !== '') {
                notesWrapper.classList.remove('hidden');
            } else {
                notesWrapper.classList.add('hidden');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        toggleConciergeNotes();
        renderCalendar();
        updateSubmitButtonState();
    });
</script>
@endsection
