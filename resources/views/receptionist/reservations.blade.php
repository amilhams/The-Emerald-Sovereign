@extends('layouts.receptionist')

@section('title', 'Daftar Reservasi | Receptionist Desk')

@section('content')
<main class="flex-1 flex flex-col min-h-screen lg:h-screen overflow-y-auto bg-[#fbf9f5]">
    <!-- Top Header -->
    <header class="min-h-[5rem] py-3 bg-white/80 backdrop-blur-md border-b border-[#e4e2de] px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-2 sticky top-0 z-20">
        <div>
            <h1 class="text-lg sm:text-xl font-bold font-['Manrope'] text-[#082717] flex items-center gap-2">
                <span class="material-symbols-outlined text-[#3b6847]">book_online</span>
                Reservations &amp; Check-In / Check-Out
            </h1>
            <p class="text-xs text-[#727972]">Kelola seluruh reservasi, verifikasi identitas, dan aktivitas kedatangan / kepulangan tamu</p>
        </div>
        <div class="flex items-center gap-3 self-start sm:self-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#c8ebd1]/40 text-[#082717] border border-[#c8ebd1] whitespace-nowrap">
                <span class="w-2 h-2 rounded-full bg-[#3b6847]"></span>
                Total {{ number_format($bookings->total()) }} Reservasi
            </span>
        </div>
    </header>

    <div class="p-4 sm:p-6 lg:p-8 space-y-5 sm:space-y-6">
        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-semibold flex items-center gap-2 shadow-sm">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl text-xs font-semibold flex items-center gap-2 shadow-sm">
                <span class="material-symbols-outlined text-[18px]">error</span>
                {{ session('error') }}
            </div>
        @endif

        <!-- Filter & Search Toolbar -->
        <div class="bg-white p-5 rounded-2xl border border-[#e4e2de] shadow-sm">
            <form action="{{ route('receptionist.reservations') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-5">
                    <label class="block text-xs font-semibold text-[#424843] mb-1">Cari Kode Booking / Nama / Email Tamu</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-2.5 text-[#727972] text-[18px]">search</span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: ESH-XXXX / John Doe..." class="w-full pl-9 pr-3 py-2 text-xs bg-[#fbf9f5] border border-[#c2c8c1] rounded-xl focus:ring-[#082717] focus:border-[#082717]">
                    </div>
                </div>

                <div class="md:col-span-4">
                    <label class="block text-xs font-semibold text-[#424843] mb-1">Status Reservasi</label>
                    <select name="status" class="w-full py-2 px-3 text-xs bg-[#fbf9f5] border border-[#c2c8c1] rounded-xl focus:ring-[#082717] focus:border-[#082717]">
                        <option value="">-- Semua Status --</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed (Siap Check-In)</option>
                        <option value="checked_in" {{ request('status') === 'checked_in' ? 'selected' : '' }}>Checked-In (Sedang Menginap)</option>
                        <option value="checked_out" {{ request('status') === 'checked_out' ? 'selected' : '' }}>Checked-Out (Selesai)</option>
                        <option value="pending_payment" {{ request('status') === 'pending_payment' ? 'selected' : '' }}>Pending Payment</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="flex-1 py-2 px-4 bg-[#082717] text-[#e3c281] rounded-xl text-xs font-bold hover:bg-[#1f3d2b] transition flex items-center justify-center gap-1.5 shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">filter_list</span>
                        Terapkan
                    </button>
                    <a href="{{ route('receptionist.reservations') }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition flex items-center justify-center" title="Reset Filter">
                        <span class="material-symbols-outlined text-[18px]">restart_alt</span>
                    </a>
                </div>
            </form>
        </div>

        <!-- Reservations Table / Mobile Cards -->
        <div class="bg-white rounded-2xl border border-[#e4e2de] shadow-sm overflow-hidden">
            <!-- Mobile & Tablet Card View -->
            <div class="lg:hidden divide-y divide-[#e4e2de]">
                @forelse($bookings as $booking)
                <div class="p-4 space-y-3 hover:bg-[#fbf9f5]/70 transition">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <a href="{{ route('receptionist.reservation.show', $booking->id) }}" class="font-mono font-bold text-sm text-[#082717] hover:underline">
                                #{{ $booking->booking_code }}
                            </a>
                            <p class="text-[11px] text-[#727972]">{{ $booking->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide whitespace-nowrap
                            @if($booking->status === 'confirmed') bg-emerald-100 text-emerald-800
                            @elseif($booking->status === 'checked_in') bg-blue-100 text-blue-800
                            @elseif($booking->status === 'checked_out') bg-gray-100 text-gray-700
                            @elseif($booking->status === 'pending_payment') bg-amber-100 text-amber-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ str_replace('_', ' ', $booking->status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs bg-[#fbf9f5] p-3 rounded-xl border border-[#e4e2de]/60">
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-[#727972] font-semibold">Tamu</p>
                            <p class="font-semibold text-[#1b1c1a] truncate">{{ $booking->customer_name }}</p>
                            <p class="text-[11px] text-[#727972] truncate">{{ $booking->customer_email }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-[#727972] font-semibold">Kamar</p>
                            <p class="font-semibold text-[#082717] truncate">{{ $booking->room->roomType->name ?? '-' }}</p>
                            <p class="text-[11px] text-[#727972]">Unit: {{ $booking->room->room_number ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-[#727972] font-semibold">Menginap</p>
                            <p class="font-medium text-[#1b1c1a]">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M') }} - {{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</p>
                            <p class="text-[11px] text-[#727972]">{{ $booking->total_nights }} Malam</p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-[#727972] font-semibold">Tagihan</p>
                            <p class="font-bold text-[#082717]">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                            <p class="text-[11px] {{ $booking->isPaid() ? 'text-emerald-700 font-semibold' : 'text-amber-700' }}">
                                {{ $booking->isPaid() ? 'Lunas' : 'Belum Lunas' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('receptionist.reservation.show', $booking->id) }}" class="flex-1 py-2 px-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-semibold transition flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                            Detail
                        </a>
                        @if($booking->isConfirmed())
                        <a href="{{ route('receptionist.reservation.show', $booking->id) }}#actions" class="flex-1 py-2 px-3 bg-[#082717] text-[#bcefc5] rounded-xl text-xs font-bold hover:bg-[#1f3d2b] transition flex items-center justify-center gap-1.5 shadow-sm">
                            <span class="material-symbols-outlined text-[16px]">key</span>
                            Check-In
                        </a>
                        @elseif($booking->isCheckedIn())
                        <a href="{{ route('receptionist.reservation.show', $booking->id) }}#actions" class="flex-1 py-2 px-3 bg-amber-600 text-white rounded-xl text-xs font-bold hover:bg-amber-700 transition flex items-center justify-center gap-1.5 shadow-sm">
                            <span class="material-symbols-outlined text-[16px]">logout</span>
                            Check-Out
                        </a>
                        @endif
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-xs text-gray-500 italic">
                    Tidak ada data reservasi yang sesuai dengan pencarian Anda.
                </div>
                @endforelse
            </div>

            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#f5f3ef] border-b border-[#e4e2de] text-[#424843] uppercase tracking-wider font-bold">
                            <th class="py-4 px-6">Kode &amp; Tanggal</th>
                            <th class="py-4 px-6">Tamu</th>
                            <th class="py-4 px-6">Tipe &amp; Unit Kamar</th>
                            <th class="py-4 px-6">Durasi Menginap</th>
                            <th class="py-4 px-6">Total Tagihan</th>
                            <th class="py-4 px-6">Status Reservasi</th>
                            <th class="py-4 px-6 text-center">Status Stay</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e4e2de]">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-[#fbf9f5] transition-colors">
                            <td class="py-4 px-6">
                                <a href="{{ route('receptionist.reservation.show', $booking->id) }}" class="font-bold text-[#082717] hover:underline flex items-center gap-1">
                                    #{{ $booking->booking_code }}
                                    <span class="material-symbols-outlined text-[14px] text-gray-400">open_in_new</span>
                                </a>
                                <span class="text-[10px] text-gray-500 block mt-0.5">
                                    {{ $booking->created_at->format('d M Y, H:i') }}
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                <div class="font-semibold text-gray-900">{{ $booking->guest_name }}</div>
                                <div class="text-[11px] text-gray-500">{{ $booking->guest_email }}</div>
                                @if($booking->guest_phone)
                                    <div class="text-[10px] text-gray-400 font-mono">{{ $booking->guest_phone }}</div>
                                @endif
                            </td>

                            <td class="py-4 px-6">
                                <div class="font-semibold text-[#082717]">{{ $booking->room->roomType->name ?? 'Sanctum Suite' }}</div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-gray-100 text-gray-700 mt-0.5">
                                    Unit: {{ $booking->room->room_number ?? 'Auto-Assigned' }}
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-800">
                                    {{ \Carbon\Carbon::parse($booking->check_in)->format('d M') }} - {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                                </div>
                                <span class="text-[10px] text-gray-500">
                                    {{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) ?: 1 }} Malam
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                <div class="font-bold text-gray-900">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </div>
                                @if($booking->isPaid())
                                    <span class="text-[10px] text-emerald-700 font-semibold flex items-center gap-0.5">
                                        <span class="material-symbols-outlined text-[12px]">verified</span> Lunas
                                    </span>
                                @else
                                    <span class="text-[10px] text-amber-700 font-medium">Belum Lunas</span>
                                @endif
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap">
                                @if($booking->status === 'confirmed')
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Confirmed
                                    </span>
                                @elseif($booking->status === 'checked_in')
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-blue-100 text-blue-800 border border-blue-200">
                                        In House
                                    </span>
                                @elseif($booking->status === 'checked_out')
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-gray-100 text-gray-700 border border-gray-200">
                                        Checked Out
                                    </span>
                                @elseif($booking->status === 'pending_payment')
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-amber-100 text-amber-800 border border-amber-200">Pending Payment</span>
                                @elseif($booking->status === 'cancelled')
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-red-100 text-red-800 border border-red-200">
                                        Cancelled
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-6 text-center">
                                @if($booking->stayRecord)
                                    @if($booking->stayRecord->isCheckedIn())
                                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Checked In
                                        </span>
                                    @elseif($booking->stayRecord->isCheckedOut())
                                        <span class="inline-flex items-center gap-1 text-[11px] font-medium text-gray-500">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Checked Out
                                        </span>
                                    @endif
                                @else
                                    <span class="text-gray-400 italic text-[11px]">-</span>
                                @endif
                            </td>

                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('receptionist.reservation.show', $booking->id) }}" class="p-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition" title="Lihat Detail Lengkap">
                                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    </a>

                                    @if($booking->isConfirmed())
                                    <a href="{{ route('receptionist.reservation.show', $booking->id) }}#actions" class="px-3 py-1.5 bg-[#082717] text-[#bcefc5] rounded-lg text-xs font-bold hover:bg-[#1f3d2b] transition flex items-center gap-1 shadow-sm">
                                        <span class="material-symbols-outlined text-[14px]">key</span> Check-In
                                    </a>
                                    @elseif($booking->isCheckedIn())
                                    <a href="{{ route('receptionist.reservation.show', $booking->id) }}#actions" class="px-3 py-1.5 bg-amber-600 text-white rounded-lg text-xs font-bold hover:bg-amber-700 transition flex items-center gap-1 shadow-sm">
                                        <span class="material-symbols-outlined text-[14px]">logout</span> Check-Out
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-gray-500 italic">
                                Tidak ada data reservasi yang sesuai dengan pencarian Anda.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($bookings->hasPages())
                <div class="p-4 border-t border-[#e4e2de] bg-white">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
