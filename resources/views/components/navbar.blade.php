<header id="main-navbar" class="sticky top-0 left-0 right-0 z-50 bg-[#082717] shadow-[0_4px_30px_rgba(0,0,0,0.1)]">
    <nav class="max-w-screen-2xl mx-auto px-6 md:px-12 py-4">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-3 md:gap-4 group">
                <img src="{{ asset('images/logo.svg') }}" alt="The Emerald Sovereign Logo" class="h-10 md:h-14 w-auto object-contain shrink-0" />
                <div class="flex flex-col justify-center">
                    <span class="font-['Manrope'] text-base md:text-xl font-extrabold tracking-tighter text-[#e3c281] leading-none">THE EMERALD SOVEREIGN</span>
                    <span class="font-['Manrope'] text-[8px] md:text-[10px] font-semibold tracking-[0.25em] text-white/70 uppercase mt-1">Hotel & Resort</span>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center gap-8">
                <a href="/rooms" class="text-white/70 hover:text-white font-['Manrope'] font-medium tracking-widest uppercase text-[12px] transition-all duration-200">
                    Our Suites
                </a>
                <a href="/#experiences" class="text-white/70 hover:text-white font-['Manrope'] font-medium tracking-widest uppercase text-[12px] transition-all duration-200">
                    Experiences
                </a>
                <a href="/#gallery" class="text-white/70 hover:text-white font-['Manrope'] font-medium tracking-widest uppercase text-[12px] transition-all duration-200">
                    Gallery
                </a>
                <a href="/#testimonials" class="text-white/70 hover:text-white font-['Manrope'] font-medium tracking-widest uppercase text-[12px] transition-all duration-200">
                    Testimonials
                </a>
            </div>

            <!-- Right side actions -->
            <div class="flex items-center gap-6">
                <!-- Check reservation button -->
                <a href="/booking/status" class="hidden md:flex items-center gap-2 text-white/70 hover:text-white font-['Manrope'] font-medium tracking-wide uppercase text-[12px] transition-all duration-200">
                    <span class="material-symbols-outlined text-sm">receipt_long</span>
                    My Booking
                </a>
                <!-- Book Now CTA -->
                <a href="/rooms" class="flex items-center gap-2 bg-[#e3c281] text-[#082717] px-6 py-2.5 rounded-lg font-['Manrope'] font-bold tracking-wide uppercase text-[12px] hover:bg-[#f0d090] active:scale-95 transition-all duration-200 shadow-lg shadow-[#e3c281]/10">
                    <span class="material-symbols-outlined text-sm">hotel</span>
                    Book Now
                </a>

                <!-- Mobile Hamburger -->
                <button class="md:hidden p-2 text-white/70 hover:text-white" onclick="toggleMobileMenu()">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-white/5 mt-4 pt-4 pb-2 space-y-2">
            <a href="/rooms" class="flex items-center gap-3 text-white/70 hover:text-white font-['Manrope'] font-medium tracking-widest uppercase text-[10px] py-2">
                <span class="material-symbols-outlined text-sm">bed</span> Our Suites
            </a>
            <a href="/#experiences" class="flex items-center gap-3 text-white/70 hover:text-white font-['Manrope'] font-medium tracking-widest uppercase text-[10px] py-2">
                <span class="material-symbols-outlined text-sm">explore</span> Experiences
            </a>
            <a href="/#gallery" class="flex items-center gap-3 text-white/70 hover:text-white font-['Manrope'] font-medium tracking-widest uppercase text-[10px] py-2">
                <span class="material-symbols-outlined text-sm">photo_library</span> Gallery
            </a>
            <a href="/#testimonials" class="flex items-center gap-3 text-white/70 hover:text-white font-['Manrope'] font-medium tracking-widest uppercase text-[10px] py-2">
                <span class="material-symbols-outlined text-sm">reviews</span> Testimonials
            </a>
            <a href="/booking/status" class="flex items-center gap-3 text-white/70 hover:text-white font-['Manrope'] font-medium tracking-widest uppercase text-[10px] py-2">
                <span class="material-symbols-outlined text-sm">receipt_long</span> My Booking
            </a>
        </div>
    </nav>
</header>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    }
</script>
