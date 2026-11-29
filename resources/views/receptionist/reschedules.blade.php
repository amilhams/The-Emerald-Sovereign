@extends('layouts.receptionist')

@section('title', 'Reschedule Audit Log | Receptionist Desk')

@section('content')
<main class="flex-1 p-6 md:p-10 overflow-y-auto max-h-screen">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold font-['Manrope'] tracking-tight text-primary">Riwayat Reschedule</h1>
            <p class="text-on-surface-variant text-sm mt-1">Audit trail seluruh perubahan jadwal menginap yang telah dilakukan tamu.</p>
        </div>
    </header>

    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-container-low text-on-surface-variant uppercase tracking-wider font-bold border-b border-outline-variant/15">
                    <tr>
                        <th class="p-4">Reservasi</th>
                        <th class="p-4">Tamu</th>
                        <th class="p-4">Jadwal Lama</th>
                        <th class="p-4">Jadwal Baru</th>
                        <th class="p-4">Alasan & Catatan</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Waktu Update</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10 text-on-surface">
                    @forelse($reschedules as $reschedule)
                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                        <td class="p-4 font-bold text-primary">
                            <div>#{{ $reschedule->booking->booking_code ?? '-' }}</div>
                            <span class="text-[10px] text-on-surface-variant font-normal">
                                {{ $reschedule->booking->room->roomType->name ?? 'Sanctum' }} (No. {{ $reschedule->booking->room->room_number ?? '-' }})
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="font-semibold">{{ $reschedule->booking->guest->name ?? '-' }}</div>
                            <div class="text-[10px] text-on-surface-variant">{{ $reschedule->booking->guest->phone ?? '-' }}</div>
                        </td>
                        <td class="p-4 text-on-surface-variant font-medium">
                            {{ \Carbon\Carbon::parse($reschedule->old_check_in)->format('d M') }} - {{ \Carbon\Carbon::parse($reschedule->old_check_out)->format('d M Y') }}
                        </td>
                        <td class="p-4 font-bold text-secondary">
                            {{ \Carbon\Carbon::parse($reschedule->new_check_in)->format('d M') }} - {{ \Carbon\Carbon::parse($reschedule->new_check_out)->format('d M Y') }}
                        </td>
                        <td class="p-4 max-w-xs truncate" title="{{ $reschedule->decision_reason }}">
                            {{ $reschedule->decision_reason ?? '-' }}
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 bg-secondary-container text-on-secondary-container font-bold rounded-full text-[10px]">
                                {{ ucfirst($reschedule->status) }}
                            </span>
                        </td>
                        <td class="p-4 text-on-surface-variant text-[11px]">
                            {{ $reschedule->created_at->format('d M Y H:i') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-on-surface-variant">
                            Belum ada riwayat perubahan jadwal menginap.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reschedules->hasPages())
        <div class="p-4 border-t border-outline-variant/15">
            {{ $reschedules->links() }}
        </div>
        @endif
    </div>
</main>
@endsection

