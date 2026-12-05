@extends('layouts.receptionist')

@section('title', 'Booking Management | Receptionist Desk')

@section('content')
<div class="flex-1 flex flex-col min-w-0 overflow-y-auto h-screen">
    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-w-0">
        <!-- Header Section -->
        <header class="pt-6 md:pt-12 px-4 sm:px-6 md:px-12 pb-6 md:pb-8">
            <div class="flex justify-between items-end">
                <div>
                    <span class="font-['Manrope'] text-[10px] uppercase tracking-[0.3em] font-bold text-[#bcefc5] mb-3 block">Front Desk Portal</span>
                    <h1 class="font-headline text-4xl font-extrabold tracking-tight text-[#082717] leading-none">Booking Management</h1>
                    <p class="mt-4 text-on-surface-variant max-w-xl text-sm leading-relaxed">Oversee all guest arrivals, current stays, and upcoming luxury experiences at The Emerald Sovereign.</p>
                </div>
            </div>
        </header>

        <!-- Table Container -->
        <div class="px-4 sm:px-6 md:px-12 pb-12 md:pb-24">
            <div class="bg-surface-container-lowest rounded-2xl shadow-[0_20px_40px_rgba(8,39,23,0.06)] overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="px-8 py-5 font-headline font-bold text-[11px] uppercase tracking-[0.15em] text-primary/60">Booking ID</th>
                            <th class="px-8 py-5 font-headline font-bold text-[11px] uppercase tracking-[0.15em] text-primary/60">Customer Name</th>
                            <th class="px-8 py-5 font-headline font-bold text-[11px] uppercase tracking-[0.15em] text-primary/60">Room / Unit</th>
                            <th class="px-8 py-5 font-headline font-bold text-[11px] uppercase tracking-[0.15em] text-primary/60">Dates</th>
                            <th class="px-8 py-5 font-headline font-bold text-[11px] uppercase tracking-[0.15em] text-primary/60">Status</th>
                            <th class="px-8 py-5 font-headline font-bold text-[11px] uppercase tracking-[0.15em] text-primary/60 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/5">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-surface-container-low/30 transition-colors group">
                            <td class="px-8 py-6 text-sm font-bold text-primary">{{ $booking->booking_code }}</td>
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-primary-fixed-dim/30 flex items-center justify-center text-primary font-bold text-xs">{{ substr($booking->guest_name, 0, 2) }}</div>
                                    <div>
                                        <div class="text-sm font-semibold text-on-surface">{{ $booking->guest_name }}</div>
                                        <div class="text-xs text-on-surface-variant">{{ $booking->guest_email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm text-on-surface">{{ $booking->room->roomType->name ?? $booking->room->name ?? 'Room' }}</div>
                                <div class="text-xs text-on-surface-variant">Unit: {{ $booking->room->room_number ?? '-' }}</div>
                            </td>
                            <td class="px-8 py-6 text-sm">
                                <div class="flex items-center gap-1.5 font-medium">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d') }} — {{ \Carbon\Carbon::parse($booking->check_out)->format('M d') }}</div>
                                <div class="text-xs text-on-surface-variant mt-0.5">{{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) ?: 1 }} Nights</div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                @if($booking->status === 'confirmed')
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-secondary-container text-on-secondary-container">Confirmed</span>
                                @elseif($booking->status === 'pending_payment')
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-tertiary-fixed text-on-tertiary-fixed-variant">Pending Payment</span>
                                @elseif($booking->status === 'checked_in')
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-primary text-on-primary">Checked In</span>
                                @elseif($booking->status === 'checked_out')
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-surface-container-highest text-on-surface-variant">Checked Out</span>
                                @else
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap bg-surface-container-high text-on-surface-variant">{{ str_replace('_', ' ', $booking->status) }}</span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end gap-2">
                                    @if($booking->isConfirmed())
                                    <form action="{{ route('receptionist.checkin', $booking->id) }}" method="POST" onsubmit="return confirm('Catat check-in untuk tamu ini?');">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-primary text-on-primary rounded-lg text-xs font-bold hover:opacity-90 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">key</span> Check-In
                                        </button>
                                    </form>
                                    @elseif($booking->isCheckedIn())
                                    <form action="{{ route('receptionist.checkout', $booking->id) }}" method="POST" onsubmit="return confirm('Catat check-out untuk tamu ini?');">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-surface-container-highest text-primary border border-outline-variant/30 rounded-lg text-xs font-bold hover:bg-surface-container flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">logout</span> Check-Out
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-8 py-12 text-center text-on-surface-variant italic">No bookings found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Bento-style Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                <div class="bg-surface-container-high p-8 rounded-3xl transition-transform hover:scale-[1.02] duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="material-symbols-outlined text-primary mb-4 block" data-icon="bed">bed</span>
                            <div class="text-3xl font-headline font-extrabold text-primary">{{ $occupancyRate }}%</div>
                            <div class="text-xs font-bold uppercase tracking-widest text-primary/40 mt-2">Active Occupancy Rate</div>
                        </div>
                    </div>
                </div>
                <div class="bg-primary text-surface-container-lowest p-8 rounded-3xl transition-transform hover:scale-[1.02] duration-300 relative overflow-hidden">
                    <div class="relative z-10">
                        <span class="material-symbols-outlined mb-4 block text-tertiary-fixed-dim" data-icon="fact_check">fact_check</span>
                        <div class="text-3xl font-headline font-extrabold">{{ $pendingVerifications }}</div>
                        <div class="text-xs font-bold uppercase tracking-widest text-surface-container-lowest/50 mt-2">Pending Payments</div>
                    </div>
                    <div class="absolute -right-4 -bottom-4 opacity-10">
                        <span class="material-symbols-outlined text-[120px]" data-icon="king_bed">king_bed</span>
                    </div>
                </div>
                <div class="bg-surface-container-low p-8 rounded-3xl transition-transform hover:scale-[1.02] duration-300">
                    <span class="material-symbols-outlined text-primary mb-4 block" data-icon="payments">payments</span>
                    <div class="text-3xl font-headline font-extrabold text-primary">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    <div class="text-xs font-bold uppercase tracking-widest text-primary/40 mt-2">Total Confirmed Revenue</div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <x-footer />
</div>
@endsection
