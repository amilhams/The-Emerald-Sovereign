<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Invoice | The Emerald Sovereign</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-error": "#ffffff",
                        "surface-container": "#efeeea",
                        "tertiary-fixed": "#ffdf9f",
                        "secondary-fixed-dim": "#a1d2aa",
                        "surface-container-low": "#f5f3ef",
                        "tertiary-container": "#483400",
                        "surface-container-highest": "#e4e2de",
                        "on-surface": "#1b1c1a",
                        "primary-fixed": "#c8ebd1",
                        "on-primary-container": "#87a890",
                        "primary-container": "#1f3d2b",
                        "tertiary": "#2e2000",
                        "on-tertiary": "#ffffff",
                        "inverse-on-surface": "#f2f0ec",
                        "on-tertiary-fixed": "#261a00",
                        "on-tertiary-fixed-variant": "#5a430e",
                        "surface-dim": "#dbdad6",
                        "on-surface-variant": "#424843",
                        "secondary-container": "#bcefc5",
                        "on-tertiary-container": "#bb9c5f",
                        "background": "#fbf9f5",
                        "outline": "#727972",
                        "surface-container-high": "#eae8e4",
                        "on-primary": "#ffffff",
                        "outline-variant": "#c2c8c1",
                        "tertiary-fixed-dim": "#e3c281",
                        "on-secondary-container": "#416e4d",
                        "error-container": "#ffdad6",
                        "on-primary-fixed": "#022111",
                        "inverse-surface": "#30312e",
                        "error": "#ba1a1a",
                        "on-error-container": "#93000a",
                        "primary": "#082717",
                        "inverse-primary": "#accfb6",
                        "primary-fixed-dim": "#accfb6",
                        "on-background": "#1b1c1a",
                        "on-secondary": "#ffffff",
                        "secondary": "#3b6847",
                        "on-secondary-fixed": "#00210d",
                        "surface-variant": "#e4e2de",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed-variant": "#2f4d3a",
                        "surface-bright": "#fbf9f5",
                        "surface-tint": "#466551",
                        "secondary-fixed": "#bcefc5",
                        "on-secondary-fixed-variant": "#234f31",
                        "surface": "#fbf9f5"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "fontFamily": {
                        "headline": ["Manrope"],
                        "body": ["Plus Jakarta Sans"],
                        "label": ["Plus Jakarta Sans"]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3, .brand-font { font-family: 'Manrope', sans-serif; }
        .document-shadow { shadow: 0 20px 40px rgba(8, 39, 23, 0.06); }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen selection:bg-tertiary-fixed-dim selection:text-primary">
    <div class="max-w-screen-2xl mx-auto px-6 md:px-12 py-8 flex flex-col gap-12">
        <header class="flex justify-between items-center no-print">
            <a class="flex items-center gap-3 group transition-all duration-300" href="{{ route('booking.status', $booking->booking_code) }}">
                <span class="material-symbols-outlined text-primary p-2 bg-surface-container-low rounded-full group-hover:-translate-x-1 transition-transform">arrow_back</span>
                <span class="font-headline font-bold text-sm tracking-widest uppercase">Back to Status</span>
            </a>
            <button onclick="window.print()" class="bg-primary text-on-primary px-6 py-2 rounded-lg font-bold text-sm tracking-wider uppercase hover:opacity-90 shadow-lg">Print PDF</button>
        </header>
            <div class="text-right">
                <div class="font-headline font-extrabold text-2xl tracking-tighter text-primary">The Emerald Sovereign</div>
                <div class="text-[10px] uppercase tracking-[0.2em] text-on-surface-variant font-medium">Boutique Hotels &amp; Resorts</div>
            </div>
        </header>

        <main class="w-full flex justify-center">
            <div class="w-full max-w-[850px] bg-surface-container-lowest shadow-[0_40px_80px_rgba(8,39,23,0.04)] rounded-xl overflow-hidden relative border border-outline-variant/10">
                <div class="h-3 bg-gradient-to-r from-primary via-primary-container to-tertiary-fixed-dim"></div>
                <div class="p-12 md:p-16 space-y-12">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-8">
                        <div class="space-y-4">
                            <h1 class="text-4xl font-headline font-extrabold tracking-tight text-primary">Invoice</h1>
                            <div class="space-y-1">
                                <p class="text-xs font-label uppercase tracking-widest text-on-surface-variant">Invoice Number</p>
                                <p class="font-bold text-lg">#{{ $booking->booking_code }}</p>
                            </div>
                        </div>
                        <div class="bg-surface-container-low p-6 rounded-lg border-l-4 border-tertiary-fixed-dim min-w-[240px]">
                            <p class="text-xs font-label uppercase tracking-widest text-on-surface-variant mb-2">Payment Due Date</p>
                            <p class="text-2xl font-headline font-bold text-primary">{{ \Carbon\Carbon::parse($booking->check_in)->format('F d, Y') }}</p>
                            <div class="mt-3 flex items-center gap-2 text-on-surface-variant text-[11px] font-bold uppercase tracking-wider">
                                <span class="material-symbols-outlined text-sm">event</span>
                                <span>{{ $booking->status }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                        <div class="space-y-3">
                            <h3 class="text-[11px] font-label uppercase tracking-[0.15em] text-on-surface-variant font-bold">Billing From</h3>
                            <div class="text-sm leading-relaxed text-on-surface/80">
                                <p class="font-bold text-on-surface">The Emerald Sovereign Ltd.</p>
                                <p>44 Whispering Pines Way</p>
                                <p>Sedona, AZ 86336</p>
                                <p>reservations@The Emerald Sovereign.com</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <h3 class="text-[11px] font-label uppercase tracking-[0.15em] text-on-surface-variant font-bold">Billing To</h3>
                            <div class="text-sm leading-relaxed text-on-surface/80">
                                <p class="font-bold text-on-surface">{{ $booking->guest_name }}</p>
                                <p>{{ $booking->guest_email }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-16">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-separate border-spacing-y-4">
                                <thead>
                                    <tr class="text-[10px] font-label uppercase tracking-[0.2em] text-on-surface-variant border-b border-outline-variant/20">
                                        <th class="pb-4 font-bold">Description</th>
                                        <th class="pb-4 font-bold text-center">Qty</th>
                                        <th class="pb-4 font-bold text-right">Price</th>
                                        <th class="pb-4 font-bold text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    <tr>
                                        <td class="py-6 border-b border-outline-variant/10">
                                            <p class="font-bold text-primary">{{ $booking->room->name }}</p>
                                            <p class="text-xs text-on-surface-variant mt-1">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d') }} - {{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }} ({{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) }} Nights)</p>
                                        </td>
                                        <td class="py-6 text-center border-b border-outline-variant/10">1</td>
                                        <td class="py-6 text-right border-b border-outline-variant/10">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                        <td class="py-6 text-right font-bold border-b border-outline-variant/10">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row justify-between items-end gap-12 pt-8">
                        <div class="flex-1 w-full hidden md:block">
                            <!-- spacer -->
                        </div>
                        <div class="w-full md:w-80 space-y-4">
                            <div class="flex justify-between items-center text-on-surface-variant">
                                <span class="text-xs font-label uppercase tracking-widest">Subtotal</span>
                                <span class="font-medium">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-on-surface-variant">
                                <span class="text-xs font-label uppercase tracking-widest">Fees &amp; Taxes</span>
                                <span class="font-medium">Rp 0</span>
                            </div>
                            <div class="h-px bg-outline-variant/30 w-full"></div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-headline font-extrabold text-primary uppercase tracking-tighter">Amount Due</span>
                                <span class="text-3xl font-headline font-extrabold text-primary tracking-tight">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pt-16 border-t border-outline-variant/10 text-center">
                        <p class="text-[11px] font-label uppercase tracking-[0.3em] text-on-surface-variant/60 leading-loose">
                            Thank you for choosing The Emerald Sovereign. Your presence completes our circle of wellness.
                        </p>
                    </div>
                </div>
                <div class="absolute top-12 right-12 opacity-5 pointer-events-none">
                    <span class="material-symbols-outlined text-[120px]" style="font-variation-settings: 'FILL' 1;">spa</span>
                </div>
            </div>
        </main>

        <footer class="w-full pt-12 pb-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 max-w-screen-2xl mx-auto border-t border-outline-variant/20 pt-12">
                <div class="space-y-4">
                    <div class="font-headline font-bold tracking-tight text-[#082717] dark:text-[#fbf9f5]">The Emerald Sovereign</div>
                    <p class="font-['Manrope'] text-sm leading-relaxed text-[#1b1c1a]/50">A curated collection of restorative spaces and mindful experiences.</p>
                </div>
                <div class="space-y-4">
                    <p class="font-bold text-xs uppercase tracking-widest text-primary">Legal</p>
                    <ul class="space-y-2">
                        <li><a class="font-['Manrope'] text-sm text-[#1b1c1a]/50 hover:text-[#082717] transition-colors underline decoration-[#e3c281] underline-offset-4" href="#">Privacy Policy</a></li>
                        <li><a class="font-['Manrope'] text-sm text-[#1b1c1a]/50 hover:text-[#082717] transition-colors underline decoration-[#e3c281] underline-offset-4" href="#">Sustainability</a></li>
                    </ul>
                </div>
                <div class="space-y-4">
                    <p class="font-bold text-xs uppercase tracking-widest text-primary">Connect</p>
                    <ul class="space-y-2">
                        <li><a class="font-['Manrope'] text-sm text-[#1b1c1a]/50 hover:text-[#082717] transition-colors underline decoration-[#e3c281] underline-offset-4" href="#">Careers</a></li>
                        <li><a class="font-['Manrope'] text-sm text-[#1b1c1a]/50 hover:text-[#082717] transition-colors underline decoration-[#e3c281] underline-offset-4" href="#">Press Kit</a></li>
                    </ul>
                </div>
                <div class="space-y-4">
                    <p class="font-bold text-xs uppercase tracking-widest text-primary">Contact</p>
                    <p class="font-['Manrope'] text-sm text-[#1b1c1a]/50">reservations@The Emerald Sovereign.com<br/>+1 (800) 555-SPA1</p>
                </div>
            </div>
            <div class="mt-12 text-center">
                <p class="font-['Manrope'] text-[10px] uppercase tracking-widest text-[#1b1c1a]/30">© 2024 The Emerald Sovereign Boutique Hotels. All rights reserved.</p>
            </div>
        </footer>
    </div>
</body>
</html>
