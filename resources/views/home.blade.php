@extends('layouts.home')

@section('title', 'The Emerald Sovereign - Experience Comfort & Luxury')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-[100svh] md:h-[921px] flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img alt="Luxury Hotel Exterior" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCwfHy1PXHOljYSOpVp_IzubK30hby1kB-CgwZXk4C3iNkz-MBK0aAX4iuSdM9tBAil0KeK3rmhRPT25Oozgq7z2JhcnV7M451rhw0JteIunp1ZCU6faYQGHE0s8-LF4gsrM3U-TIoCasMXOJtOiHx7K_MZfOqB1JsP8yVB6CsRT9x6175zoHYGG5pjsEz4FAn05zoJb4nSwO5V9rEc1G2ikrTgjz0afMJWtZdeLjscg2OAXT5B8d1S-zfz62Fr2dDSltWVikvbjVw"/>
        <div class="absolute inset-0 bg-primary/60 backdrop-blur-[2px]"></div>
    </div>
    <div class="relative z-10 w-full max-w-screen-2xl mx-auto px-6 md:px-12 py-24 md:py-0 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-6 md:space-y-8">
            <span class="inline-block px-4 py-1 rounded-full bg-tertiary-fixed-dim/20 text-tertiary-fixed-dim font-label text-xs uppercase tracking-[0.2em] font-semibold border border-tertiary-fixed-dim/30">
                The Ultimate Retreat
            </span>
            <h1 class="text-4xl sm:text-6xl md:text-8xl font-extrabold text-surface-bright leading-[1.1] tracking-tighter">
                Experience Comfort <br/>& Luxury
            </h1>
            <p class="text-surface-bright/80 text-base md:text-lg max-w-lg font-light leading-relaxed">
                Nestled in the heart of the untouched wilderness, we offer a curated sanctuary for the modern explorer seeking silence and sophistication.
            </p>
            <div class="flex flex-wrap gap-3 md:gap-4">
                <a href="/rooms" class="inline-block bg-tertiary-fixed-dim text-primary px-7 md:px-10 py-4 md:py-5 rounded-md font-headline font-bold uppercase text-xs tracking-widest hover:opacity-90 transition-all shadow-xl shadow-primary/20 text-center">
                    Book Now
                </a>
                <a href="#suites" class="inline-block border border-surface-bright/30 text-surface-bright px-7 md:px-10 py-4 md:py-5 rounded-md font-headline font-bold uppercase text-xs tracking-widest hover:bg-surface-bright/10 transition-all text-center">
                    View Suites
                </a>
            </div>
        </div>
        <!-- Booking Widget -->
        <div class="hidden lg:block">
            <div class="bg-surface-container-lowest/10 backdrop-blur-xl border border-surface-bright/10 p-8 rounded-xl shadow-2xl">
                <h3 class="text-surface-bright font-headline text-xl mb-6 font-semibold">Reserve Your Stay</h3>
                <form action="/rooms" method="GET" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-surface-bright/60 text-[10px] uppercase tracking-widest font-bold">Check In</label>
                            <div class="bg-primary-container text-surface-bright p-3 rounded-lg flex items-center gap-3 relative overflow-hidden focus-within:ring-2 focus-within:ring-tertiary-fixed-dim transition-all">
                                <span class="material-symbols-outlined text-sm z-10" data-icon="calendar_today">calendar_today</span>
                                <input type="date" name="checkin" min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" class="bg-transparent border-none text-sm focus:ring-0 w-full text-white z-10 cursor-pointer [&::-webkit-calendar-picker-indicator]:opacity-0 [&::-webkit-calendar-picker-indicator]:absolute [&::-webkit-calendar-picker-indicator]:inset-0 [&::-webkit-calendar-picker-indicator]:w-full [&::-webkit-calendar-picker-indicator]:h-full [&::-webkit-calendar-picker-indicator]:cursor-pointer appearance-none" style="color-scheme: dark;" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" required>
                                <span class="material-symbols-outlined text-sm absolute right-3 pointer-events-none z-10">expand_more</span>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-surface-bright/60 text-[10px] uppercase tracking-widest font-bold">Check Out</label>
                            <div class="bg-primary-container text-surface-bright p-3 rounded-lg flex items-center gap-3 relative overflow-hidden focus-within:ring-2 focus-within:ring-tertiary-fixed-dim transition-all">
                                <span class="material-symbols-outlined text-sm z-10" data-icon="event">event</span>
                                <input type="date" name="checkout" min="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}" class="bg-transparent border-none text-sm focus:ring-0 w-full text-white z-10 cursor-pointer [&::-webkit-calendar-picker-indicator]:opacity-0 [&::-webkit-calendar-picker-indicator]:absolute [&::-webkit-calendar-picker-indicator]:inset-0 [&::-webkit-calendar-picker-indicator]:w-full [&::-webkit-calendar-picker-indicator]:h-full [&::-webkit-calendar-picker-indicator]:cursor-pointer appearance-none" style="color-scheme: dark;" value="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}" required>
                                <span class="material-symbols-outlined text-sm absolute right-3 pointer-events-none z-10">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-tertiary-fixed-dim text-primary py-4 rounded-lg font-headline font-bold uppercase text-xs tracking-widest mt-4">
                        Check Availability
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>


<a href="/rooms" class="lg:hidden bg-[#082717] px-6 py-5 -mt-8 relative z-20 mx-6 rounded-xl shadow-2xl flex items-center justify-between group active:scale-95 transition-all border border-white/5">
    <div class="flex flex-col">
        <span class="text-white font-headline font-bold tracking-tight">Reserve Your Stay</span>
        <span class="text-white/50 text-[10px] uppercase tracking-widest font-medium mt-0.5">Check availability & prices</span>
    </div>
    <div class="bg-[#e3c281] w-10 h-10 rounded-lg flex items-center justify-center shadow-lg group-hover:translate-x-1 transition-transform">
        <span class="material-symbols-outlined text-[#082717] text-xl font-bold">arrow_forward</span>
    </div>
</a>


<section id="experiences" class="py-16 md:py-32 bg-surface">
    <div class="max-w-screen-2xl mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-24 items-center">
        <div class="relative group">
            <div class="absolute -top-6 -left-6 w-48 h-48 bg-surface-container-high rounded-xl -z-10 transition-transform group-hover:-translate-x-2 group-hover:-translate-y-2 duration-500"></div>
            <img alt="Interior Design" class="rounded-xl w-full aspect-[4/5] object-cover shadow-lg" data-alt="Elegant minimalist hotel interior featuring organic wooden furniture, linen curtains, and soft natural morning light filtering through high windows" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCvOJUF2sxowVVATDLBRUmSRoXn8APgVA8L-LOya41zz_kfkSXvpSJe0UteLhnHbRbDelLCDqoPSD5E5iO9rv6nzqDu6wyS6JX9_ysDlBOycyQlb2QMD9NWCn1az8ze2QNPxaaDmZAxTr_hW5BL295lOsDCSOQMdXBwMf1xFEKv4woj9vshC36b_NnGMooirxENj9HtAW7iowGA8xZhzyEObqM6XHObBXXvrNh3beC6JNIJ9qTNvm_uyIgWI4FirorCYB9Nfh2Suio"/>
            <div class="absolute -bottom-8 -right-8 bg-primary-container p-8 rounded-xl text-surface-bright shadow-2xl max-w-xs hidden lg:block">
                <p class="font-headline italic text-lg font-light leading-relaxed">
                    "Every corner is designed to bring you closer to nature, without compromising on modern luxury."
                </p>
            </div>
        </div>
        <div class="space-y-8">
            <div class="space-y-4">
                <span class="text-on-secondary-container font-label text-xs uppercase tracking-[0.3em] font-bold">Our Philosophy</span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-primary tracking-tighter leading-tight">A Design Led By The Soul Of Nature</h2>
            </div>
            <p class="text-on-surface-variant text-lg leading-relaxed font-light">
                The Emerald Sovereign was born from the idea that luxury should be a sensory experience. Our architecture follows the natural contours of the land, using local materials that age beautifully with time. 
            </p>
            <div class="grid grid-cols-2 gap-8 pt-6">
                <div class="space-y-2">
                    <h4 class="text-primary font-headline font-bold text-3xl">12</h4>
                    <p class="text-on-surface-variant text-xs uppercase tracking-widest font-bold">Private Suites</p>
                </div>
                <div class="space-y-2">
                    <h4 class="text-primary font-headline font-bold text-3xl">100%</h4>
                    <p class="text-on-surface-variant text-xs uppercase tracking-widest font-bold">Sustainable Energy</p>
                </div>
            </div>
            <div class="pt-8">
                <p class="inline-flex items-center gap-3 text-primary font-headline font-bold uppercase text-xs tracking-[0.2em] group border-b-2 border-tertiary-fixed-dim pb-1">
                   Booking Now
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Room Preview Section -->
<section id="suites" class="py-16 md:py-32 bg-surface-container-low">
    <div class="max-w-screen-2xl mx-auto px-6 md:px-12">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
            <div class="space-y-4 max-w-xl">
                <span class="text-on-secondary-container font-label text-xs uppercase tracking-[0.3em] font-bold">Accommodation</span>
                <h2 class="text-5xl font-extrabold text-primary tracking-tighter">Your Private Retreat</h2>
            </div>
        </div>
        
        <!-- We will replace this static grid with dynamic data later, but for now we keep the mockups -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Suite 1 -->
            <div class="group">
                <div class="overflow-hidden rounded-xl aspect-[3/4] mb-6 relative">
                    <img alt="Forest View Suite" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="{{asset('images/the-emerald-sovereign-canopy-suite.jpg')}}"/>
                    
                </div>
                <h3 class="text-2xl font-bold text-primary mb-2">The Canopy Suite</h3>
                <p class="text-on-surface-variant text-sm font-light leading-relaxed mb-4">Elevated views above the forest line with a private cedar hot tub and wrap-around terrace.</p>
                <div class="flex gap-4 text-primary/60 text-xs">
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm" data-icon="king_bed">king_bed</span> King Size</span>
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm" data-icon="hot_tub">hot_tub</span> Private Spa</span>
                </div>
            </div>
            
            <!-- Suite 2 -->
            <div class="group">
                <div class="overflow-hidden rounded-xl aspect-[3/4] mb-6 relative">
                    <img alt="Garden Pavilion" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDyF8PwmrDzxpWnYYLjLPAvdN7AF70BJu-id4zWw3XaKnd-W1jLSHjnljLbRq1tCdJ0uA1KOz34CoEpGjfM4IGGkuGqUMSemw3EdKW0PdzFrL175DR9JCgSlllUheLyZRgZTLsD1BdTpL0YJeRTP-_sST5C6T3cYyqDbFX4N2BSmYXjKKJdBlsqcMdPKSX6bE52rmiWkDlBMXtqpjCkWIVWycz6VpfT7AJPjX0Ha3FEktc3wKMyl1WnsJgexomWGotBA8_W5mxM57c"/>
                    
                </div>
                <h3 class="text-2xl font-bold text-primary mb-2">Garden Pavilion</h3>
                <p class="text-on-surface-variant text-sm font-light leading-relaxed mb-4">Immersive ground-level living integrated with a private botanical courtyard and outdoor shower.</p>
                <div class="flex gap-4 text-primary/60 text-xs">
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm" data-icon="nature_people">nature_people</span> Private Garden</span>
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm" data-icon="shower">shower</span> Rain Shower</span>
                </div>
            </div>
            
            <!-- Suite 3 -->
            <div class="group">
                <div class="overflow-hidden rounded-xl aspect-[3/4] mb-6 relative">
                    <img alt="Riverside Lodge" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="{{ asset('images/the-emerald-sovereign-riverside-villa.jpg') }}"/>
                    
                </div>
                <h3 class="text-2xl font-bold text-primary mb-2">Riverside Lodge</h3>
                <p class="text-on-surface-variant text-sm font-light leading-relaxed mb-4">Secluded lodge along the river bank featuring a wood-burning fireplace and acoustic glass.</p>
                <div class="flex gap-4 text-primary/60 text-xs">
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm" data-icon="fireplace">fireplace</span> Fireplace</span>
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm" data-icon="waves">waves</span> River View</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Facilities Section -->
<section class="py-16 md:py-32 bg-surface">
    <div class="max-w-screen-2xl mx-auto px-6 md:px-12">
        <div class="text-center max-w-2xl mx-auto mb-20 space-y-4">
            <span class="text-on-secondary-container font-label text-xs uppercase tracking-[0.3em] font-bold">Curation</span>
            <h2 class="text-5xl font-extrabold text-primary tracking-tighter">Everything At Your Fingertips</h2>
            <p class="text-on-surface-variant font-light">We provide the space for you to reconnect with yourself and the world around you through curated wellness and dining experiences.</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-px bg-outline-variant/15 border border-outline-variant/15 rounded-2xl overflow-hidden">
            <div class="bg-surface p-12 text-center flex flex-col items-center group hover:bg-surface-container-low transition-colors duration-300">
                <span class="material-symbols-outlined text-4xl text-primary mb-6" data-icon="spa">spa</span>
                <h4 class="font-headline font-bold text-primary mb-2">Holistic Spa</h4>
                <p class="text-on-surface-variant text-xs font-light leading-relaxed">Treatments using forest-sourced botanicals.</p>
            </div>
            <div class="bg-surface p-12 text-center flex flex-col items-center group hover:bg-surface-container-low transition-colors duration-300">
                <span class="material-symbols-outlined text-4xl text-primary mb-6" data-icon="restaurant">restaurant</span>
                <h4 class="font-headline font-bold text-primary mb-2">Farm-to-Table</h4>
                <p class="text-on-surface-variant text-xs font-light leading-relaxed">Chef-led dining with organic seasonal produce.</p>
            </div>
            <div class="bg-surface p-12 text-center flex flex-col items-center group hover:bg-surface-container-low transition-colors duration-300">
                <span class="material-symbols-outlined text-4xl text-primary mb-6" data-icon="fitness_center">fitness_center</span>
                <h4 class="font-headline font-bold text-primary mb-2">Forest Gym</h4>
                <p class="text-on-surface-variant text-xs font-light leading-relaxed">Open-air fitness pavilion with personal training.</p>
            </div>
            <div class="bg-surface p-12 text-center flex flex-col items-center group hover:bg-surface-container-low transition-colors duration-300">
                <span class="material-symbols-outlined text-4xl text-primary mb-6" data-icon="pool">pool</span>
                <h4 class="font-headline font-bold text-primary mb-2">Infinity Pool</h4>
                <p class="text-on-surface-variant text-xs font-light leading-relaxed">Heated saltwater pool overlooking the valley.</p>
            </div>
            <div class="bg-surface p-12 text-center flex flex-col items-center group hover:bg-surface-container-low transition-colors duration-300">
                <span class="material-symbols-outlined text-4xl text-primary mb-6" data-icon="self_improvement">self_improvement</span>
                <h4 class="font-headline font-bold text-primary mb-2">Yoga Studio</h4>
                <p class="text-on-surface-variant text-xs font-light leading-relaxed">Daily sunrise and sunset meditation sessions.</p>
            </div>
            <div class="bg-surface p-12 text-center flex flex-col items-center group hover:bg-surface-container-low transition-colors duration-300">
                <span class="material-symbols-outlined text-4xl text-primary mb-6" data-icon="local_library">local_library</span>
                <h4 class="font-headline font-bold text-primary mb-2">Private Library</h4>
                <p class="text-on-surface-variant text-xs font-light leading-relaxed">A curated collection of art and nature volumes.</p>
            </div>
            <div class="bg-surface p-12 text-center flex flex-col items-center group hover:bg-surface-container-low transition-colors duration-300">
                <span class="material-symbols-outlined text-4xl text-primary mb-6" data-icon="wine_bar">wine_bar</span>
                <h4 class="font-headline font-bold text-primary mb-2">Organic Bar</h4>
                <p class="text-on-surface-variant text-xs font-light leading-relaxed">Natural wines and craft cocktails.</p>
            </div>
            <div class="bg-surface p-12 text-center flex flex-col items-center group hover:bg-surface-container-low transition-colors duration-300">
                <span class="material-symbols-outlined text-4xl text-primary mb-6" data-icon="concierge">concierge</span>
                <h4 class="font-headline font-bold text-primary mb-2">24/7 Concierge</h4>
                <p class="text-on-surface-variant text-xs font-light leading-relaxed">Personalized local experience arrangements.</p>
            </div>
        </div>
    </div>
</section>

<section id="testimonials" class="py-32 bg-[#F8F6F2]">
    <div class="max-w-screen-2xl mx-auto px-12">
        <div class="text-center max-w-2xl mx-auto mb-20 space-y-4">
            <span class="text-on-secondary-container font-label text-xs uppercase tracking-[0.3em] font-bold">Testimonials</span>
            <h2 class="text-5xl font-extrabold text-primary tracking-tighter">Whispers of Tranquility</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-surface-container-lowest p-10 rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] flex flex-col justify-between space-y-8">
                <div class="space-y-6">
                    <div class="flex gap-1">
                        @for($i = 0; $i < 5; $i++)
                        <span class="material-symbols-outlined text-[16px] text-[#C8A96A]" style="font-variation-settings: 'FILL' 1;">star</span>
                        @endfor
                    </div>
                    <p class="text-on-surface-variant text-lg font-light italic leading-relaxed">"An absolute dream. The attention to detail in every aspect of our stay, from the architecture to the locally sourced meals, was beyond compare."</p>
                </div>
                <div class="flex items-center justify-between pt-6 border-t border-outline-variant/20">
                    <span class="font-headline font-bold text-primary">Eleanor Vance</span>
                    <span class="text-[10px] uppercase tracking-wider font-bold text-on-secondary-container bg-secondary-container/50 px-2 py-1 rounded-sm">Verified Resident</span>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="bg-surface-container-lowest p-10 rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] flex flex-col justify-between space-y-8">
                <div class="space-y-6">
                    <div class="flex gap-1">
                        @for($i = 0; $i < 4; $i++)
                        <span class="material-symbols-outlined text-[16px] text-[#C8A96A]" style="font-variation-settings: 'FILL' 1;">star</span>
                        @endfor
                        <span class="material-symbols-outlined text-[16px] text-[#C8A96A]" style="font-variation-settings: 'FILL' 0;">star</span>
                    </div>
                    <p class="text-on-surface-variant text-lg font-light italic leading-relaxed">"Waking up to the mist rolling over the pines from our Riverside Lodge is a memory I will cherish forever. True serenity."</p>
                </div>
                <div class="flex items-center justify-between pt-6 border-t border-outline-variant/20">
                    <span class="font-headline font-bold text-primary">Julian Blackwood</span>
                    <span class="text-[10px] uppercase tracking-wider font-bold text-on-secondary-container bg-secondary-container/50 px-2 py-1 rounded-sm">Verified Resident</span>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="bg-surface-container-lowest p-10 rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] flex flex-col justify-between space-y-8">
                <div class="space-y-6">
                    <div class="flex gap-1">
                        @for($i = 0; $i < 5; $i++)
                        <span class="material-symbols-outlined text-[16px] text-[#C8A96A]" style="font-variation-settings: 'FILL' 1;">star</span>
                        @endfor
                    </div>
                    <p class="text-on-surface-variant text-lg font-light italic leading-relaxed">"The holistic spa treatments left me feeling completely rejuvenated. This place is a masterclass in understated luxury."</p>
                </div>
                <div class="flex items-center justify-between pt-6 border-t border-outline-variant/20">
                    <span class="font-headline font-bold text-primary">Sophia Chen</span>
                    <span class="text-[10px] uppercase tracking-wider font-bold text-on-secondary-container bg-secondary-container/50 px-2 py-1 rounded-sm">Verified Resident</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section (Bento Grid) -->
<section id="gallery" class="py-16 md:py-32 bg-primary">
    <div class="max-w-screen-2xl mx-auto px-6 md:px-12">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-10 md:mb-16 gap-4">
            <div class="space-y-4">
                <span class="text-tertiary-fixed-dim font-label text-xs uppercase tracking-[0.3em] font-bold">Atmosphere</span>
                <h2 class="text-5xl font-extrabold text-surface-bright tracking-tighter">Captured Moments</h2>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-12 md:grid-rows-2 gap-4 md:h-[800px]">
            <div class="col-span-8 row-span-1 rounded-xl overflow-hidden relative">
                <img alt="Indoor Lounge" class="w-full h-full object-cover" src="{{ asset('images/the-emerald-sovereign-luxury-suite-interior.jpg') }}"/>
            </div>
            <div class="col-span-4 row-span-2 rounded-xl overflow-hidden relative">
                <img alt="Outdoor View" class="w-full h-full object-cover" src="{{ asset('images/the-emerald-sovereign-sanctuary-lounge.jpg') }}"/>
            </div>
            <div class="col-span-4 row-span-1 rounded-xl overflow-hidden relative">
                <img alt="Fine Dining" class="w-full h-full object-cover" src="{{ asset('images/the-emerald-sovereign-resort-pool.jpg') }}"/>
            </div>
            <div class="col-span-4 row-span-1 rounded-xl overflow-hidden relative">
                <img alt="Infinity Pool" class="w-full h-full object-cover" src="{{ asset('images/the-emerald-sovereign-private-terrace.jpg') }}"/>
            </div>
        </div>
    </div>
</section>
<!-- Testimonials Section -->


<!-- CTA Section -->
<section class="py-32 bg-surface text-center">
    <div class="max-w-4xl mx-auto px-12 space-y-8">
        <h2 class="text-6xl font-extrabold text-primary tracking-tighter leading-tight">Ready to Find Your <br/>Sanctuary?</h2>
        <p class="text-on-surface-variant text-xl font-light">Spaces are limited. Secure your journey to rejuvenation today.</p>
        <div class="pt-8">
            <a href="/booking" class="inline-block bg-tertiary-fixed-dim text-primary px-16 py-6 rounded-md font-headline font-bold uppercase text-xs tracking-widest hover:scale-105 transition-transform shadow-2xl">
                Book Your Suite
            </a>
        </div>
    </div>
</section>
@endsection
