@extends('layouts.admin')

@section('title', 'Cancellations Management | Admin The Sanctuary')

@section('content')
<main class="flex-1 p-6 md:p-10 overflow-y-auto max-h-screen">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold font-['Manrope'] tracking-tight text-primary">Permohonan Pembatalan</h1>
            <p class="text-on-surface-variant text-sm mt-1">Daftar pengajuan pembatalan reservasi oleh tamu yang membutuhkan persetujuan.</p>
        </div>
    </header>

    @if(session('success'))
        <div class="mb-6 p-4 bg-secondary-container/30 border border-secondary text-on-secondary-container rounded-xl text-sm font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px] text-secondary">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-error-container/30 border border-error text-error rounded-xl text-sm font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">error</span>
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-container-low text-on-surface-variant uppercase tracking-wider font-bold border-b border-outline-variant/15">
                    <tr>
                        <th class="p-4">Reservasi</th>
                        <th class="p-4">Tamu</th>
                        <th class="p-4">Periode Menginap</th>
                        <th class="p-4">Alasan Tamu</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Diajukan</th>
                        <th class="p-4 text-right">Pemrosesan Refund</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10 text-on-surface">
                    @forelse($cancellations as $cancel)
                    @php
                        $refund = $cancel->refunds->first();
                        $refundAmount = $refund ? 'Rp ' . number_format($refund->amount, 0, ',', '.') : '-';
                        $refundDest = $refund ? ($refund->bank_name ?? 'Bank') . ' - ' . ($refund->account_number ?? '-') . ' (a.n. ' . ($refund->account_holder_name ?? '-') . ')' : 'Tidak ada refund dana';
                    @endphp
                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                        <td class="p-4 font-bold text-primary">
                            <div>#{{ $cancel->booking->booking_code }}</div>
                            <span class="text-[10px] text-on-surface-variant font-normal">
                                {{ $cancel->booking->room->roomType->name ?? 'Sanctum' }} (No. {{ $cancel->booking->room->room_number ?? '-' }})
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="font-semibold">{{ $cancel->booking->guest->name ?? '-' }}</div>
                            <div class="text-[10px] text-on-surface-variant">{{ $cancel->requested_by }}</div>
                        </td>
                        <td class="p-4 font-medium">
                            {{ \Carbon\Carbon::parse($cancel->booking->check_in)->format('d M') }} - {{ \Carbon\Carbon::parse($cancel->booking->check_out)->format('d M Y') }}
                        </td>
                        <td class="p-4 max-w-xs truncate" title="{{ $cancel->reason }}">
                            {{ $cancel->reason ?? '-' }}
                        </td>
                        <td class="p-4">
                            @if(in_array($cancel->status, ['pending', 'submitted']))
                                <span class="px-2.5 py-1 bg-amber-100 text-amber-800 font-bold rounded-full text-[10px] inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                    Pending
                                </span>
                            @elseif(in_array($cancel->status, ['success', 'approved']))
                                <span class="px-2.5 py-1 bg-secondary-container text-on-secondary-container font-bold rounded-full text-[10px] inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                    Success
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-surface-container-high text-on-surface-variant font-bold rounded-full text-[10px]">{{ ucfirst($cancel->status) }}</span>
                            @endif
                        </td>
                        <td class="p-4 text-on-surface-variant">
                            {{ $cancel->requested_at ? $cancel->requested_at->format('d M Y H:i') : $cancel->created_at->format('d M Y H:i') }}
                        </td>
                        <td class="p-4 text-right">
                            @if(in_array($cancel->status, ['pending', 'submitted']))
                            <div class="flex items-center justify-end">
                                <button type="button" 
                                    onclick="openProcessModal(
                                        '{{ $cancel->id }}', 
                                        '{{ $cancel->booking->booking_code }}', 
                                        '{{ addslashes($cancel->booking->guest->name ?? '-') }}', 
                                        '{{ $refundAmount }}', 
                                        '{{ addslashes($refundDest) }}'
                                    )"
                                    class="px-3.5 py-1.5 bg-primary text-on-primary rounded-lg font-bold text-[11px] hover:opacity-90 transition-opacity flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[15px]">sync_alt</span>
                                    Proses
                                </button>
                            </div>
                            @elseif(in_array($cancel->status, ['success', 'approved']))
                                <span class="text-secondary font-bold text-[11px] inline-flex items-center justify-end gap-1">
                                    <span class="material-symbols-outlined text-[15px]">check</span>
                                    Success
                                </span>
                            @else
                                <span class="text-on-surface-variant/60 italic text-[11px]">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-on-surface-variant">
                            Belum ada pengajuan pembatalan reservasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($cancellations->hasPages())
        <div class="p-4 border-t border-outline-variant/15">
            {{ $cancellations->links() }}
        </div>
        @endif
    </div>
</main>

<!-- Modal Konfirmasi / Double Checking Pemrosesan Pembatalan & Refund -->
<div id="process-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface-container-lowest max-w-md w-full rounded-2xl p-6 shadow-2xl border border-outline-variant/20">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-2xl">verified_user</span>
            </div>
            <div>
                <h3 class="font-headline text-base font-bold text-primary">Konfirmasi Pemrosesan Refund</h3>
                <p class="text-xs text-on-surface-variant">Double-checking pengiriman dana dan pembatalan kamar.</p>
            </div>
        </div>

        <form id="process-cancellation-form" action="" method="POST" class="space-y-4">
            @csrf
            <div class="p-3.5 bg-surface-container-low rounded-xl text-xs space-y-2 border border-outline-variant/15">
                <div class="flex justify-between items-center py-0.5 border-b border-outline-variant/10">
                    <span class="text-on-surface-variant">Kode Booking:</span>
                    <strong id="modal-booking-code" class="text-primary font-mono"></strong>
                </div>
                <div class="flex justify-between items-center py-0.5 border-b border-outline-variant/10">
                    <span class="text-on-surface-variant">Nama Tamu:</span>
                    <strong id="modal-guest-name" class="text-on-surface"></strong>
                </div>
                <div class="flex justify-between items-center py-0.5 border-b border-outline-variant/10">
                    <span class="text-on-surface-variant">Nominal Refund:</span>
                    <strong id="modal-refund-amount" class="text-primary font-bold text-sm"></strong>
                </div>
                <div class="py-0.5">
                    <span class="text-on-surface-variant block mb-1">Tujuan Pengembalian:</span>
                    <span id="modal-refund-dest" class="font-medium text-on-surface block bg-surface-container-lowest p-2 rounded-lg border border-outline-variant/10 font-mono text-[11px]"></span>
                </div>
            </div>

            <!-- Checkbox Double-checking -->
            <div class="p-3 bg-amber-50/60 border border-amber-200/70 rounded-xl">
                <label class="flex items-start gap-2.5 cursor-pointer text-xs text-amber-950 select-none">
                    <input type="checkbox" id="modal-check-confirm" onchange="toggleConfirmButton()" required
                        class="mt-0.5 w-4 h-4 text-primary rounded border-outline focus:ring-primary">
                    <span class="leading-relaxed">
                        Saya memastikan bahwa <strong>dana pengembalian telah dikirimkan</strong> ke pihak terkait dan menyetujui pelepasan status reservasi kamar ini.
                    </span>
                </label>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeProcessModal()" 
                    class="px-4 py-2 rounded-xl text-xs font-semibold bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors">
                    Batal
                </button>
                <button type="submit" id="btn-submit-process" disabled
                    class="px-4 py-2 rounded-xl text-xs font-bold bg-primary text-on-primary disabled:opacity-40 disabled:cursor-not-allowed hover:opacity-90 transition-all flex items-center gap-1.5 shadow-sm">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                    Konfirmasi Selesai
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openProcessModal(cancelId, bookingCode, guestName, refundAmount, refundDest) {
        const form = document.getElementById('process-cancellation-form');
        form.action = `/admin/cancellations/${cancelId}/approve`;
        document.getElementById('modal-booking-code').innerText = `#${bookingCode}`;
        document.getElementById('modal-guest-name').innerText = guestName;
        document.getElementById('modal-refund-amount').innerText = refundAmount;
        document.getElementById('modal-refund-dest').innerText = refundDest;
        
        const checkbox = document.getElementById('modal-check-confirm');
        checkbox.checked = false;
        toggleConfirmButton();

        document.getElementById('process-modal').classList.remove('hidden');
    }

    function closeProcessModal() {
        document.getElementById('process-modal').classList.add('hidden');
    }

    function toggleConfirmButton() {
        const checkbox = document.getElementById('modal-check-confirm');
        const submitBtn = document.getElementById('btn-submit-process');
        submitBtn.disabled = !checkbox.checked;
    }
</script>
@endsection
