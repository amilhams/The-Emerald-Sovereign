@extends('layouts.home')

@section('title', 'Status Pembayaran - The Emerald Sovereign')

@section('content')
<div class="flex-grow container mx-auto px-6 py-16 max-w-2xl text-center">
    <div class="bg-surface-container-lowest rounded-2xl shadow-[0_20px_40px_rgba(8,39,23,0.06)] p-10 md:p-12 border border-outline-variant/15">
        @if($type === 'finish')
            <div class="w-20 h-20 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="material-symbols-outlined text-[44px]">check_circle</span>
            </div>
            <h1 class="font-headline text-3xl font-extrabold text-primary mb-3">Pembayaran Selesai</h1>
            <p class="text-on-surface-variant mb-8">{{ $message }}</p>
        @elseif($type === 'unfinish')
            <div class="w-20 h-20 bg-tertiary-fixed/30 text-tertiary rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="material-symbols-outlined text-[44px]">pending</span>
            </div>
            <h1 class="font-headline text-3xl font-extrabold text-[#856404] mb-3">Menunggu Pembayaran</h1>
            <p class="text-on-surface-variant mb-8">{{ $message }}</p>
        @else
            <div class="w-20 h-20 bg-error-container/40 text-error rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="material-symbols-outlined text-[44px]">error</span>
            </div>
            <h1 class="font-headline text-3xl font-extrabold text-error mb-3">Kendala Pembayaran</h1>
            <p class="text-on-surface-variant mb-8">{{ $message }}</p>
        @endif

        @if($booking)
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('booking.status', $booking->booking_code) }}" class="bg-primary text-on-primary px-8 py-3.5 rounded-xl font-bold text-sm tracking-wider uppercase hover:opacity-95 transition-all">
                    Lihat Status Booking
                </a>
                <a href="{{ route('home') }}" class="bg-surface-container border border-outline-variant/30 text-primary px-8 py-3.5 rounded-xl font-bold text-sm tracking-wider uppercase hover:bg-surface-container-high transition-all">
                    Kembali ke Beranda
                </a>
            </div>
        @else
            <a href="{{ route('home') }}" class="bg-primary text-on-primary px-8 py-3.5 rounded-xl font-bold text-sm tracking-wider uppercase hover:opacity-95 transition-all">
                Kembali ke Beranda
            </a>
        @endif
    </div>
</div>
@endsection

