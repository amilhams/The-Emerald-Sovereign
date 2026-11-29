@extends('layouts.receptionist')

@section('title', 'Cancellations Management | Receptionist Desk')

@section('content')
<main class="flex-1 p-6 md:p-10 overflow-y-auto max-h-screen">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold font-['Manrope'] tracking-tight text-primary">Permohonan Pembatalan</h1>
            <p class="text-on-surface-variant text-sm mt-1">Daftar pengajuan pembatalan reservasi oleh tamu (Mode Pantau / Read-Only).</p>
        </div>
        <div class="px-4 py-2 bg-surface-container-highest rounded-xl text-xs font-semibold text-on-surface-variant flex items-center gap-2 border border-outline-variant/20">
            <span class="material-symbols-outlined text-[18px] text-secondary">visibility</span>
            <span>Mode Lihat Saja</span>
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
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10 text-on-surface">
                    @forelse($cancellations as $cancel)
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
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-on-surface-variant">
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
@endsection
