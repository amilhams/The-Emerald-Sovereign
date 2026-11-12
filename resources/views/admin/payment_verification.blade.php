@extends('layouts.admin')

@section('title', 'Payment Verification | Admin Dashboard')

@section('header_nav')
    <span class="font-['Manrope'] font-medium tracking-wide uppercase text-[11px] text-surface/80">Verification Portal</span>
    <span class="font-['Manrope'] font-medium tracking-wide uppercase text-[11px] text-tertiary-fixed-dim border-b-2 border-tertiary-fixed-dim pb-1">Payment Queue</span>
@endsection

@section('header_id', 'ID: #' . $booking->booking_code)

@section('content')
<main class="flex-1 flex flex-col h-screen overflow-hidden">
    <!-- Header -->
    <header class="flex justify-between items-center px-12 py-6 w-full bg-primary z-50 shadow-[0_20px_40px_rgba(8,39,23,0.06)]">
        <div class="flex items-center gap-6">
            <h1 class="font-['Manrope'] text-2xl font-bold tracking-tighter text-surface">THE EMERALD SOVEREIGN</h1>
            <nav class="hidden lg:flex items-center gap-8">
                <span class="font-['Manrope'] font-medium tracking-wide uppercase text-[11px] text-surface/80">Verification Portal</span>
                <span class="font-['Manrope'] font-medium tracking-wide uppercase text-[11px] text-tertiary-fixed-dim border-b-2 border-tertiary-fixed-dim pb-1">Payment Queue</span>
            </nav>
        </div>
        <div class="flex items-center gap-4">
            <button class="p-2 text-surface/80 hover:text-surface transition-colors">
                <span class="material-symbols-outlined">notifications</span>
            </button>
            <div class="h-6 w-[1px] bg-surface/20"></div>
            <span class="font-['Manrope'] font-medium tracking-wide uppercase text-[11px] text-surface">ID: #{{ $booking->booking_code }}</span>
        </div>
    </header>
    <!-- Split View Layout -->
    <div class="flex-1 flex flex-col md:flex-row overflow-hidden">
    <!-- Left Panel: Details -->
    <section class="w-full md:w-[450px] lg:w-[500px] flex flex-col bg-surface overflow-y-auto">
        <div class="p-12 space-y-10">
            <!-- Breadcrumb/Back -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-on-surface/40 hover:text-on-surface transition-colors group w-max">
                <span class="material-symbols-outlined text-sm group-hover:-translate-x-1 transition-transform">arrow_back</span>
                <span class="font-['Manrope'] font-bold text-[10px] uppercase tracking-[0.2em]">Back to Dashboard</span>
            </a>
            
            <!-- Booking Profile -->
            <div class="space-y-6">
                <div class="flex items-end justify-between">
                    <h2 class="text-4xl font-extrabold tracking-tight text-primary">Verification Details</h2>
                    <span class="px-3 py-1 bg-tertiary-fixed text-on-tertiary-container text-[10px] font-bold uppercase tracking-widest rounded-full">Pending Review</span>
                </div>
                
                <!-- Guest Info Card -->
                <div class="bg-surface-container-low p-6 rounded-xl space-y-4">
                    <div class="flex gap-4 items-center">
                        <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-surface font-bold text-lg">
                            {{ collect(explode(' ', $booking->guest_name))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('') }}
                        </div>
                        <div>
                            <h3 class="font-bold text-primary">{{ $booking->guest_name }}</h3>
                            <p class="text-xs text-on-surface/50">{{ $booking->guest_email }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 pt-4 border-t border-outline-variant/15">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface/40 mb-1">Check-In</p>
                            <p class="text-sm font-semibold">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface/40 mb-1">Check-Out</p>
                            <p class="text-sm font-semibold">{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Suite Summary -->
            <div class="space-y-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface/40">Accommodation</p>
                <div class="flex gap-4">
                    <div class="w-24 h-24 rounded-xl overflow-hidden flex-shrink-0">
                        <img class="w-full h-full object-cover" data-alt="room image" src="{{ $booking->room->image_url }}"/>
                    </div>
                    <div class="flex flex-col justify-center">
                        <h4 class="font-bold text-primary text-lg">{{ $booking->room->name }}</h4>
                        <p class="text-sm text-on-surface/60">Capacity: {{ $booking->room->capacity }} Persons</p>
                        <p class="text-xs mt-1 italic text-secondary font-medium">All-Inclusive Wellness Package</p>
                    </div>
                </div>
            </div>
            
            <!-- Invoice Breakdown -->
            <div class="space-y-6">
                <p class="text-[10px] font-bold uppercase tracking-widest text-on-surface/40">Invoice Summary</p>
                <div class="space-y-3">
                    <div class="flex justify-between items-baseline">
                        <span class="text-sm font-bold text-primary">Total Amount Due</span>
                        <span class="text-2xl font-extrabold text-primary">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
    
    <!-- Right Panel: Image Preview -->
    <section class="flex-1 bg-surface-container-low flex flex-col relative">
        <!-- Toolbar for Preview -->
        <div class="absolute top-8 left-8 right-8 flex justify-between items-center z-10">
            <div></div>
            @if($booking->payment)
            <a href="{{ asset('storage/' . $booking->payment->proof_path) }}" download="Payment_Proof_{{ $booking->booking_code }}" class="bg-surface/80 backdrop-blur-md px-6 py-3 rounded-full hover:bg-surface transition-colors shadow-sm flex items-center gap-2 text-xs font-bold uppercase tracking-widest">
                <span class="material-symbols-outlined text-sm">download</span>
                Download Document
            </a>
            @endif
        </div>
        
        <!-- Proof Image Canvas -->
        <div class="flex-1 flex items-center justify-center p-12 overflow-hidden">
            <div class="w-full max-w-2xl aspect-[1/1.4] bg-white rounded-lg shadow-2xl overflow-hidden relative group cursor-zoom-in">
                @if($booking->payment && $booking->payment->proof_path && $booking->payment->proof_path !== 'mock_payment.jpg')
                    <img class="w-full h-full object-contain opacity-90 hover:opacity-100 transition-opacity" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($booking->payment->proof_path) }}"/>
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-6xl mb-4 text-outline">image_not_supported</span>
                        <p class="font-bold">No valid payment proof found.</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Action Footer -->
        <footer class="bg-surface-container-lowest p-8 flex items-center justify-between shadow-[0_-10px_30px_rgba(8,39,23,0.04)] border-t border-outline-variant/10">
            <div class="flex gap-4">
                <form action="{{ route('admin.approve_payment', $booking->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-8 py-4 bg-primary text-surface rounded-xl flex items-center gap-3 transition-all duration-300 hover:opacity-90 active:scale-95">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        <span class="font-['Manrope'] font-bold uppercase tracking-widest text-xs">Approve Payment</span>
                    </button>
                </form>
                <form action="{{ route('admin.reject_payment', $booking->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-8 py-4 bg-surface text-error border border-error/20 rounded-xl flex items-center gap-3 transition-all duration-300 hover:bg-error/5 active:scale-95">
                        <span class="material-symbols-outlined">cancel</span>
                        <span class="font-['Manrope'] font-bold uppercase tracking-widest text-xs">Reject Submission</span>
                    </button>
                </form>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-[10px] font-bold uppercase tracking-widest text-on-surface/40">Mark as:</span>
                <div class="flex gap-2">
                    <button class="px-4 py-2 bg-surface-container-low text-on-surface/60 rounded-lg text-[10px] font-bold uppercase tracking-widest hover:bg-surface-container-high transition-colors">Partial</button>
                    <button class="px-4 py-2 bg-surface-container-low text-on-surface/60 rounded-lg text-[10px] font-bold uppercase tracking-widest hover:bg-surface-container-high transition-colors">Escalate</button>
                </div>
            </div>
        </footer>
    </section>
</div>
</main>
@endsection
