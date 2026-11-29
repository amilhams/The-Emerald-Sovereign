@extends('layouts.admin')

@section('title', 'Log Pencairan Dana (Refunds) | Admin The Sanctuary')

@section('content')
<main class="flex-1 p-6 md:p-10 overflow-y-auto max-h-screen">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold font-['Manrope'] tracking-tight text-primary">Riwayat &amp; Log Pencairan Dana (Refunds)</h1>
            <p class="text-on-surface-variant text-sm mt-1">Audit log seluruh data permohonan dan pencairan pengembalian dana kepada tamu (Read-Only Log).</p>
        </div>
        <div class="px-4 py-2 bg-surface-container-highest rounded-xl text-xs font-semibold text-on-surface-variant flex items-center gap-2 border border-outline-variant/20">
            <span class="material-symbols-outlined text-[18px] text-secondary">history</span>
            <span>Audit Log Data</span>
        </div>
    </header>

    @if(session('success'))
        <div class="mb-6 p-4 bg-secondary-container/30 border border-secondary text-on-secondary-container rounded-xl text-sm font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px] text-secondary">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-container-low text-on-surface-variant uppercase tracking-wider font-bold border-b border-outline-variant/15">
                    <tr>
                        <th class="p-4">Reservasi</th>
                        <th class="p-4">Nominal Refund</th>
                        <th class="p-4">Metode &amp; Rekening Tujuan</th>
                        <th class="p-4">Status Refund</th>
                        <th class="p-4">Diproses Oleh</th>
                        <th class="p-4">Waktu Update</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10 text-on-surface">
                    @forelse($refunds as $refund)
                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                        <td class="p-4 font-bold text-primary">
                            <div>#{{ $refund->cancellation->booking->booking_code ?? '-' }}</div>
                            <span class="text-[10px] text-on-surface-variant font-normal">
                                {{ $refund->cancellation->booking->guest->name ?? '-' }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="font-bold text-primary text-sm">Rp {{ number_format($refund->amount, 0, ',', '.') }}</div>
                            <span class="text-[10px] text-secondary font-medium">90% Saldo Bersih</span>
                        </td>
                        <td class="p-4">
                            @if($refund->refund_method === 'ewallet')
                                <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded font-semibold text-[10px]">E-Wallet</span>
                                <div class="text-[11px] text-on-surface-variant mt-1">{{ $refund->bank_name ?? 'E-Wallet' }} ({{ $refund->account_number ?? '-' }})</div>
                                <div class="text-[10px] text-on-surface-variant">a.n. {{ $refund->account_holder_name ?? '-' }}</div>
                            @else
                                <div class="font-bold text-on-surface">{{ $refund->bank_name ?? 'Bank Transfer' }}</div>
                                <div class="font-mono text-xs">{{ $refund->account_number ?? '-' }}</div>
                                <div class="text-[10px] text-on-surface-variant">a.n. {{ $refund->account_holder_name ?? '-' }}</div>
                            @endif
                        </td>
                        <td class="p-4">
                            @if(in_array($refund->status, ['submitted', 'pending', 'processing']))
                                <span class="px-2.5 py-1 bg-amber-100 text-amber-800 font-bold rounded-full text-[10px] inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                    Pending
                                </span>
                            @elseif($refund->status === 'success')
                                <span class="px-2.5 py-1 bg-secondary-container text-on-secondary-container font-bold rounded-full text-[10px] inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                    Success / Disbursed
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-error-container text-error font-bold rounded-full text-[10px]">{{ ucfirst($refund->status) }}</span>
                            @endif
                        </td>
                        <td class="p-4 text-on-surface-variant text-[11px]">
                            @if($refund->processedBy)
                                <div class="font-semibold text-on-surface">{{ $refund->processedBy->name }}</div>
                                <div class="text-[10px] text-on-surface-variant">{{ $refund->processed_at?->format('d M Y H:i') }}</div>
                            @else
                                <span class="italic text-on-surface-variant/50">Belum diproses</span>
                            @endif
                        </td>
                        <td class="p-4 text-on-surface-variant text-[11px]">
                            {{ $refund->updated_at ? $refund->updated_at->format('d M Y H:i') : $refund->created_at->format('d M Y H:i') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-on-surface-variant">
                            Belum ada riwayat / log permohonan pencairan refund.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($refunds->hasPages())
        <div class="p-4 border-t border-outline-variant/15">
            {{ $refunds->links() }}
        </div>
        @endif
    </div>
</main>
@endsection
