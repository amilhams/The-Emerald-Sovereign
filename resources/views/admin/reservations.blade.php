@extends('layouts.admin')

@section('title', 'Daftar Reservasi | The Emerald Sovereign Hotel')

@section('content')
<main class="flex-1 flex flex-col h-screen overflow-y-auto bg-[#fbf9f5]">
    <!-- Top Header -->
    <header class="h-20 bg-white/80 backdrop-blur-md border-b border-[#e4e2de] px-8 flex items-center justify-between sticky top-0 z-20">
        <div>
            <h1 class="text-xl font-bold font-['Manrope'] text-[#082717] flex items-center gap-2">
                <span class="material-symbols-outlined text-[#3b6847]">book_online</span>
                Reservations &amp; Check-In / Check-Out
            </h1>
            <p class="text-xs text-[#727972]">Kelola seluruh reservasi, verifikasi identitas, dan aktivitas kedatangan / kepulangan tamu</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#c8ebd1]/40 text-[#082717] border border-[#c8ebd1]">
                <span class="w-2 h-2 rounded-full bg-[#3b6847]"></span>
                Total {{ number_format($bookings->total()) }} Reservasi
            </span>
        </div>
    </header>

    <div class="p-8 space-y-6">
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
            <form action="{{ route('admin.reservations') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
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
                    <button type="submit" class="flex-1 bg-[#082717] text-[#e3c281] py-2 px-4 rounded-xl text-xs font-bold hover:bg-[#1f3d2b] transition flex items-center justify-center gap-1 shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">filter_alt</span> Filter
                    </button>
                    <a href="{{ route('admin.reservations') }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition flex items-center justify-center" title="Reset Filter">
                        <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                    </a>
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl border border-[#e4e2de] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#f5f3ef] border-b border-[#e4e2de] text-[#424843] uppercase tracking-wider font-semibold">
                            <th class="py-4 px-5">Kode Booking</th>
                            <th class="py-4 px-4">Nama Pelanggan</th>
                            <th class="py-4 px-4">Tipe &amp; Unit Kamar</th>
                            <th class="py-4 px-4">Jadwal Menginap</th>
                            <th class="py-4 px-4 text-center">Status Pembayaran</th>
                            <th class="py-4 px-4 text-center">Status Reservasi</th>
                            <th class="py-4 px-5 text-right">Aksi Administrasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e4e2de]">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-[#fbf9f5] transition">
                            <td class="py-4 px-5 whitespace-nowrap">
                                <a href="{{ route('admin.reservation.show', $booking->id) }}" class="font-bold text-[#082717] hover:underline flex items-center gap-1">
                                    {{ $booking->booking_code }}
                                    <span class="material-symbols-outlined text-[14px] text-gray-400">arrow_forward</span>
                                </a>
                                <span class="text-[11px] text-[#727972] block">{{ $booking->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-semibold text-[#1b1c1a]">{{ $booking->guest_name }}</div>
                                <div class="text-[11px] text-[#727972]">{{ $booking->guest_email }}</div>
                                <div class="text-[10px] text-gray-400">{{ $booking->guest_phone ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-medium text-[#1b1c1a]">{{ $booking->room->roomType->name ?? $booking->room->name ?? 'Room' }}</div>
                                <div class="text-[11px] text-[#3b6847] font-bold">Unit: {{ $booking->room->room_number ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-medium text-[#1b1c1a]">
                                    {{ \Carbon\Carbon::parse($booking->check_in)->format('d M') }} — {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                                </div>
                                <div class="text-[11px] text-[#727972]">
                                    {{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) ?: 1 }} Malam
                                </div>
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                @php
                                    $isPaid = $booking->payments->where('internal_status', 'paid')->isNotEmpty() || in_array($booking->status, \App\Models\Booking::PAID_STATUSES);
                                @endphp
                                @if($isPaid)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800">
                                        <span class="material-symbols-outlined text-[12px]">verified</span> Lunas
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800">
                                        <span class="material-symbols-outlined text-[12px]">pending</span> Belum Lunas
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                @if($booking->status === 'confirmed')
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Confirmed
                                    </span>
                                @elseif($booking->status === 'checked_in')
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-[#082717] text-[#e3c281] shadow-sm">
                                        Checked-In
                                    </span>
                                @elseif($booking->status === 'checked_out')
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-gray-100 text-gray-700 border border-gray-200">
                                        Checked-Out
                                    </span>
                                @elseif($booking->status === 'pending_payment')
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-amber-50 text-amber-700 border border-amber-200">Pending Payment</span>
                                @else
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-red-50 text-red-700 border border-red-200">
                                        {{ str_replace('_', ' ', $booking->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.reservation.show', $booking->id) }}" class="p-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition" title="Lihat Detail Lengkap">
                                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                                    </a>

                                    @if($booking->isConfirmed())
                                    <a href="{{ route('admin.reservation.show', $booking->id) }}#actions" class="px-3 py-1.5 bg-[#082717] text-[#e3c281] rounded-lg text-xs font-bold hover:bg-[#1f3d2b] transition flex items-center gap-1 shadow-sm">
                                        <span class="material-symbols-outlined text-[16px]">key</span> Check-In
                                    </a>
                                    @elseif($booking->isCheckedIn())
                                    <a href="{{ route('admin.reservation.show', $booking->id) }}#actions" class="px-3 py-1.5 bg-amber-600 text-white rounded-lg text-xs font-bold hover:bg-amber-700 transition flex items-center gap-1 shadow-sm">
                                        <span class="material-symbols-outlined text-[16px]">logout</span> Check-Out
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-[#727972]">
                                <span class="material-symbols-outlined text-4xl block text-gray-300 mb-2">event_busy</span>
                                Tidak ada data reservasi yang sesuai dengan kriteria filter/pencarian.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($bookings->hasPages())
            <div class="p-4 border-t border-[#e4e2de] bg-[#fbf9f5]">
                {{ $bookings->links() }}
            </div>
            @endif
        </div>
    </div>
</main>
@endsection
