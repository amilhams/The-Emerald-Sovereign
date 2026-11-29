<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Complete Your Reservation | The Sanctuary</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Plus+Jakarta+Sans:wght@300;400;500;600&amp;display=swap" rel="stylesheet"/>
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
        h1, h2, h3 { font-family: 'Manrope', sans-serif; }
    </style>
</head>
<body class="bg-background text-on-surface selection:bg-tertiary-fixed-dim selection:text-primary">
    <header class="w-full bg-primary py-8 px-8 md:px-12 flex justify-between items-center z-50">
        <a href="/" class="font-headline text-2xl font-bold tracking-tighter text-surface-container-lowest">
            THE EMERALD SOVEREIGN
        </a>
        <a class="font-label text-[11px] uppercase tracking-widest text-surface-container-lowest opacity-70 hover:opacity-100 transition-opacity flex items-center gap-2" href="/rooms">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Suites
        </a>
    </header>
    
    <main class="max-w-screen-2xl mx-auto px-6 md:px-12 py-16 md:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            <div class="lg:col-span-7 space-y-20">
                <section>
                    <span class="font-label text-[11px] uppercase tracking-[0.2em] text-on-surface-variant mb-4 block">Secure Checkout</span>
                    <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-primary mb-8 leading-[1.1]">
                        Complete Your <br/><span class="text-on-primary-container italic font-normal">Reservation</span>
                    </h1>
                    <p class="text-on-surface-variant max-w-lg leading-relaxed text-lg">
                        You are one step away from tranquility. Please provide your details below to finalize your curated stay.
                    </p>
                </section>
                
                @if(session('error'))
                <div class="bg-error-container text-error p-6 rounded-xl flex items-center gap-4">
                    <span class="material-symbols-outlined">error</span>
                    <p class="font-medium text-sm">{{ session('error') }}</p>
                </div>
                @endif
                
                <form action="/booking" method="POST" class="space-y-16">
                    @csrf
                    <!-- We will populate these hidden fields with selected room and dates later -->
                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                    <input type="hidden" name="checkin" value="{{ $checkin }}">
                    <input type="hidden" name="checkout" value="{{ $checkout }}">
                    <input type="hidden" name="total_price" value="{{ $totalPrice }}">

                    <section class="space-y-8">
                        <h2 class="text-2xl font-bold text-primary flex items-center gap-4">
                            <span class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center text-sm font-label">01</span>
                            Guest Details
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-10">
                            <div class="relative group">
                                <label class="block font-label text-[10px] uppercase tracking-widest text-on-surface-variant mb-2">First Name</label>
                                <input name="first_name" required class="w-full bg-transparent border-b border-outline-variant py-3 focus:outline-none focus:border-primary transition-colors placeholder:text-surface-dim font-medium" placeholder="Julian" type="text"/>
                            </div>
                            <div class="relative group">
                                <label class="block font-label text-[10px] uppercase tracking-widest text-on-surface-variant mb-2">Last Name</label>
                                <input name="last_name" required class="w-full bg-transparent border-b border-outline-variant py-3 focus:outline-none focus:border-primary transition-colors placeholder:text-surface-dim font-medium" placeholder="Vanderbilt" type="text"/>
                            </div>
                            <div class="relative group">
                                <label class="block font-label text-[10px] uppercase tracking-widest text-on-surface-variant mb-2">Email Address</label>
                                <input name="email" required class="w-full bg-transparent border-b border-outline-variant py-3 focus:outline-none focus:border-primary transition-colors placeholder:text-surface-dim font-medium" placeholder="julian@atlier.com" type="email"/>
                            </div>
                            <div class="relative group">
                                <label class="block font-label text-[10px] uppercase tracking-widest text-on-surface-variant mb-2">Phone Number</label>
                                <input name="phone" class="w-full bg-transparent border-b border-outline-variant py-3 focus:outline-none focus:border-primary transition-colors placeholder:text-surface-dim font-medium" placeholder="+1 (555) 000-0000" type="tel"/>
                            </div>
                        </div>
                    </section>
                    
                    


                    <button type="submit" class="hidden" id="submit-booking-btn"></button>
                </form>
            </div>
            
            <aside class="lg:col-span-5 sticky top-12">
                @php
                    $roomName = $room->roomType->name ?? $room->name ?? 'Sanctuary Suite';
                    $roomImage = $room->roomType->image_url ?? $room->image_url ?? '/images/riverside.jpg';
                    if (empty($roomImage)) {
                        $roomImage = '/images/riverside.jpg';
                    }
                @endphp
                <div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-[0_20px_40px_rgba(8,39,23,0.06)] border border-outline-variant/10">
                    <div class="relative h-60 w-full overflow-hidden bg-surface-container">
                        <img alt="{{ $roomName }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105" src="{{ $roomImage }}" onerror="this.src='/images/riverside.jpg'"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 bg-primary/95 text-surface-container-lowest px-4 py-2 rounded-lg text-xs font-label uppercase tracking-widest backdrop-blur-sm shadow-md font-bold">
                            {{ $roomName }}
                        </div>
                    </div>
                    <div class="p-8 space-y-8">
                        <div class="flex justify-between items-start border-b border-surface-container pb-8">
                            <div>
                                <h3 class="text-xl font-bold text-primary">Stay Details</h3>
                                <p class="text-sm text-on-surface-variant">{{ \Carbon\Carbon::parse($checkin)->format('M d') }} — {{ \Carbon\Carbon::parse($checkout)->format('M d, Y') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-sm font-label text-on-surface-variant uppercase tracking-tighter">{{ $nights }} Night{{ $nights > 1 ? 's' : '' }}</span>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-on-surface-variant">Standard Rate ({{ $nights }} night{{ $nights > 1 ? 's' : '' }})</span>
                                <span class="font-medium text-primary">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-on-surface-variant">Taxes &amp; Fees (10%)</span>
                                <span class="font-medium text-primary">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="pt-8 border-t border-surface-container flex justify-between items-end">
                            <div>
                                <span class="block text-xs font-label text-on-surface-variant uppercase tracking-widest mb-1">Total Balance</span>
                                <span class="text-4xl font-extrabold text-primary tracking-tighter">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>
                            <span class="material-symbols-outlined text-on-primary-container" style="font-variation-settings: 'FILL' 1;">verified</span>
                        </div>
                        <button onclick="document.getElementById('submit-booking-btn').click()" class="w-full py-5 bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-on-tertiary-fixed font-bold rounded-xl transition-all active:scale-[0.98] shadow-sm flex items-center justify-center gap-3">
                            Confirm Reservation
                            <span class="material-symbols-outlined text-lg">arrow_forward</span>
                        </button>
                        
                    </div>
                </div>
            
            </aside>
        </div>
    </main>
    
    <x-footer />
</body>
</html>
