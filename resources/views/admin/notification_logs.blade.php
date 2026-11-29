@extends('layouts.admin')

@section('title', 'Riwayat Pengiriman Email | The Emerald Sovereign')

@section('content')
<main class="flex-1 flex flex-col h-screen overflow-y-auto bg-[#fbf9f5]">
    <!-- Top Header -->
    <header class="h-20 bg-white/80 backdrop-blur-md border-b border-[#e4e2de] px-8 flex items-center justify-between sticky top-0 z-20">
        <div>
            <h1 class="text-xl font-bold font-['Manrope'] text-[#082717] flex items-center gap-2">
                <span class="material-symbols-outlined text-[#3b6847]">mark_email_read</span>
                Email Notification Logs
            </h1>
            <p class="text-xs text-[#727972]">Audit trail dan riwayat pengiriman email otomatis pelanggan</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#c8ebd1]/40 text-[#082717] border border-[#c8ebd1]">
                <span class="w-2 h-2 rounded-full bg-[#3b6847] animate-pulse"></span>
                SMTP Active
            </span>
        </div>
    </header>

    <div class="p-8 space-y-6">
        <!-- Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-[#e4e2de] shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-[#727972] uppercase tracking-wider">Total Email</p>
                    <p class="text-2xl font-extrabold text-[#082717] mt-1">{{ number_format($stats['total']) }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#082717]/5 flex items-center justify-center text-[#082717]">
                    <span class="material-symbols-outlined">mail</span>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-[#e4e2de] shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Berhasil Terkirim</p>
                    <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ number_format($stats['sent']) }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                    <span class="material-symbols-outlined">check_circle</span>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-[#e4e2de] shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-red-600 uppercase tracking-wider">Gagal Terkirim</p>
                    <p class="text-2xl font-extrabold text-red-600 mt-1">{{ number_format($stats['failed']) }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-red-600">
                    <span class="material-symbols-outlined">error</span>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-[#e4e2de] shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">Pending / Antrean</p>
                    <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ number_format($stats['pending']) }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                    <span class="material-symbols-outlined">hourglass_empty</span>
                </div>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="bg-white p-5 rounded-2xl border border-[#e4e2de] shadow-sm">
            <form action="{{ route('admin.email_logs') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-4">
                    <label class="block text-xs font-semibold text-[#424843] mb-1">Cari Booking / Email / Subjek</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-2.5 text-[#727972] text-[18px]">search</span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: ESH-XXXX / customer@gmail.com..." class="w-full pl-9 pr-3 py-2 text-xs bg-[#fbf9f5] border border-[#c2c8c1] rounded-xl focus:ring-[#082717] focus:border-[#082717]">
                    </div>
                </div>

                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-[#424843] mb-1">Status Pengiriman</label>
                    <select name="status" class="w-full py-2 px-3 text-xs bg-[#fbf9f5] border border-[#c2c8c1] rounded-xl focus:ring-[#082717] focus:border-[#082717]">
                        <option value="">-- Semua Status --</option>
                        <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Terkirim (Sent)</option>
                        <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Gagal (Failed)</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-[#424843] mb-1">Jenis Email</label>
                    <select name="type" class="w-full py-2 px-3 text-xs bg-[#fbf9f5] border border-[#c2c8c1] rounded-xl focus:ring-[#082717] focus:border-[#082717]">
                        <option value="">-- Semua Jenis --</option>
                        <option value="booking_created" {{ request('type') === 'booking_created' ? 'selected' : '' }}>Konfirmasi Reservasi</option>
                        <option value="payment_confirmed" {{ request('type') === 'payment_confirmed' ? 'selected' : '' }}>Konfirmasi Pembayaran</option>
                        <option value="cancellation_update" {{ request('type') === 'cancellation_update' ? 'selected' : '' }}>Pembatalan (Cancellation)</option>
                        <option value="reschedule_update" {{ request('type') === 'reschedule_update' ? 'selected' : '' }}>Perubahan Jadwal (Reschedule)</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 bg-[#082717] text-[#e3c281] py-2 px-4 rounded-xl text-xs font-bold hover:bg-[#1f3d2b] transition flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">filter_alt</span> Filter
                    </button>
                    <a href="{{ route('admin.email_logs') }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition flex items-center justify-center" title="Reset Filter">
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
                            <th class="py-3.5 px-5">Waktu</th>
                            <th class="py-3.5 px-4">Penerima</th>
                            <th class="py-3.5 px-4">Ref. Booking</th>
                            <th class="py-3.5 px-4">Jenis &amp; Subjek</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi / Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e4e2de]">
                        @forelse($logs as $log)
                        <tr class="hover:bg-[#fbf9f5] transition">
                            <td class="py-3.5 px-5 text-[#727972] whitespace-nowrap">
                                <span class="font-semibold text-[#1b1c1a] block">{{ $log->created_at->format('d M Y') }}</span>
                                <span class="text-[11px]">{{ $log->created_at->format('H:i:s') }} WIB</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-[#1b1c1a]">{{ $log->recipient_email }}</div>
                                <div class="text-[11px] text-[#727972]">{{ $log->booking->guest_name ?? $log->booking->guest->full_name ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if($log->booking)
                                    <a href="{{ route('admin.reservation.show', $log->booking->id) }}" class="inline-flex items-center gap-1 text-[#3b6847] hover:underline font-bold">
                                        {{ $log->booking->booking_code }}
                                        <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                    </a>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gray-100 text-gray-700 mb-1">
                                    {{ str_replace('_', ' ', $log->type) }}
                                </div>
                                <div class="font-medium text-[#1b1c1a] truncate max-w-xs">{{ $log->subject }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if($log->delivery_status === 'sent')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                        <span class="material-symbols-outlined text-[13px]">check</span> Terkirim
                                    </span>
                                @elseif($log->delivery_status === 'failed')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-red-100 text-red-800">
                                        <span class="material-symbols-outlined text-[13px]">close</span> Gagal
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                        <span class="material-symbols-outlined text-[13px]">schedule</span> Pending
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                @if($log->delivery_status === 'failed' && $log->error_message)
                                    <button type="button" onclick="showErrorModal('{{ addslashes($log->recipient_email) }}', '{{ addslashes($log->error_message) }}')" class="text-xs text-red-600 hover:text-red-800 font-bold inline-flex items-center gap-0.5">
                                        <span class="material-symbols-outlined text-[14px]">info</span> Error Info
                                    </button>
                                @else
                                    <span class="text-[11px] text-[#727972]">{{ $log->sent_at ? $log->sent_at->diffForHumans() : '-' }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#727972]">
                                <span class="material-symbols-outlined text-4xl block text-gray-300 mb-2">inbox</span>
                                Belum ada riwayat pengiriman email yang tercatat.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($logs->hasPages())
            <div class="p-4 border-t border-[#e4e2de] bg-[#fbf9f5]">
                {{ $logs->links() }}
            </div>
            @endif
        </div>
    </div>
</main>

<!-- Modal Error Detail -->
<div id="errorModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 class="text-sm font-bold text-red-700 flex items-center gap-2">
                <span class="material-symbols-outlined text-red-600">error</span>
                Detail Kegagalan Pengiriman Email
            </h3>
            <button type="button" onclick="closeErrorModal()" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="mt-4 space-y-3">
            <div>
                <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">Penerima</label>
                <p id="modalRecipient" class="text-xs font-semibold text-gray-800 mt-0.5"></p>
            </div>
            <div>
                <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">Pesan Kesalahan (Error Trace)</label>
                <div id="modalErrorMessage" class="mt-1 p-3 bg-red-50 text-red-800 text-xs rounded-xl font-mono overflow-x-auto max-h-48 border border-red-100 whitespace-pre-wrap"></div>
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <button type="button" onclick="closeErrorModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function showErrorModal(recipient, error) {
        document.getElementById('modalRecipient').textContent = recipient;
        document.getElementById('modalErrorMessage').textContent = error;
        document.getElementById('errorModal').classList.remove('hidden');
    }
    function closeErrorModal() {
        document.getElementById('errorModal').classList.add('hidden');
    }
</script>
@endsection
