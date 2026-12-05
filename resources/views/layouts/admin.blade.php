<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Admin Dashboard | The Sanctuary')</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&amp;family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
        h1, h2, h3, .headline { font-family: 'Manrope', sans-serif; }
    </style>
</head>
<body class="bg-background text-on-surface min-h-screen flex flex-col md:flex-row overflow-x-hidden">
    <!-- Mobile Header -->
    <header class="md:hidden sticky top-0 z-30 flex items-center justify-between bg-[#082717] text-white px-4 py-3 shadow-lg">
        <div class="flex items-center gap-3 min-w-0">
            <img src="{{ asset('images/logo.svg') }}" alt="The Emerald Sovereign Logo" class="h-8 w-auto object-contain shrink-0" />
            <div class="flex flex-col justify-center min-w-0">
                <span class="font-['Manrope'] text-xs font-extrabold tracking-tighter text-[#e3c281] leading-none truncate">THE EMERALD SOVEREIGN</span>
                <span class="font-['Manrope'] text-[8px] font-semibold tracking-[0.2em] text-white/70 uppercase mt-0.5">Admin Portal</span>
            </div>
        </div>
        <button type="button" onclick="toggleAdminMobileMenu()" class="p-2 rounded-lg text-white/80 hover:text-white hover:bg-white/10 transition-colors" aria-label="Open menu">
            <span class="material-symbols-outlined text-2xl">menu</span>
        </button>
    </header>

    <!-- Mobile Drawer Backdrop -->
    <div id="admin-mobile-backdrop" onclick="toggleAdminMobileMenu()" class="fixed inset-0 bg-black/60 z-40 hidden md:hidden backdrop-blur-xs"></div>

    <!-- Sidebar Navigation -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full md:translate-x-0 md:static md:flex flex-col h-screen bg-[#082717] text-white p-6 space-y-4 shadow-2xl md:z-10 md:sticky md:top-0 transition-transform duration-300 ease-in-out overflow-y-auto">
        <div class="flex items-center justify-between mb-6 md:mb-10 mt-2">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.svg') }}" alt="The Emerald Sovereign Logo" class="h-10 w-auto object-contain shrink-0" />
                <div class="flex flex-col justify-center">
                    <span class="font-['Manrope'] text-sm font-extrabold tracking-tighter text-[#e3c281] leading-none">THE EMERALD SOVEREIGN</span>
                    <span class="font-['Manrope'] text-[8px] font-semibold tracking-[0.25em] text-white/70 uppercase mt-1">Admin Portal</span>
                </div>
            </div>
            <button type="button" onclick="toggleAdminMobileMenu()" class="md:hidden p-1.5 rounded-lg text-white/70 hover:text-white hover:bg-white/10" aria-label="Close menu">
                <span class="material-symbols-outlined text-xl">close</span>
            </button>
        </div>
        <nav class="flex-1 space-y-3">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'bg-[#e3c281] text-[#082717] shadow-lg shadow-[#e3c281]/20' : 'text-white/60 hover:bg-white/10 hover:text-white' }} flex items-center gap-4 px-5 py-3.5 rounded-xl transition-all duration-300 font-['Manrope'] font-bold text-sm tracking-wide" href="{{ route('admin.dashboard') }}">
                <span class="material-symbols-outlined text-[20px]" {!! request()->routeIs('admin.dashboard') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' !!}>dashboard</span>
                <span>Dashboard</span>
            </a>
            <a class="{{ request()->routeIs('admin.reservations*') ? 'bg-[#e3c281] text-[#082717] shadow-lg shadow-[#e3c281]/20' : 'text-white/60 hover:bg-white/10 hover:text-white' }} flex items-center gap-4 px-5 py-3.5 rounded-xl transition-all duration-300 font-['Manrope'] font-bold text-sm tracking-wide" href="{{ route('admin.reservations') }}">
                <span class="material-symbols-outlined text-[20px]" {!! request()->routeIs('admin.reservations*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' !!}>book_online</span>
                <span>Reservations</span>
            </a>
            <a class="{{ request()->routeIs('admin.rooms') ? 'bg-[#e3c281] text-[#082717] shadow-lg shadow-[#e3c281]/20' : 'text-white/60 hover:bg-white/10 hover:text-white' }} flex items-center gap-4 px-5 py-3.5 rounded-xl transition-all duration-300 font-['Manrope'] font-bold text-sm tracking-wide" href="{{ route('admin.rooms') }}">
                <span class="material-symbols-outlined text-[20px]" {!! request()->routeIs('admin.rooms') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' !!}>bed</span>
                <span>Room Inventory</span>
            </a>
            <a class="{{ request()->routeIs('admin.cancellations') ? 'bg-[#e3c281] text-[#082717] shadow-lg shadow-[#e3c281]/20' : 'text-white/60 hover:bg-white/10 hover:text-white' }} flex items-center gap-4 px-5 py-3.5 rounded-xl transition-all duration-300 font-['Manrope'] font-bold text-sm tracking-wide" href="{{ route('admin.cancellations') }}">
                <span class="material-symbols-outlined text-[20px]" {!! request()->routeIs('admin.cancellations') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' !!}>cancel</span>
                <span>Cancellations</span>
            </a>
            <a class="{{ request()->routeIs('admin.refunds') ? 'bg-[#e3c281] text-[#082717] shadow-lg shadow-[#e3c281]/20' : 'text-white/60 hover:bg-white/10 hover:text-white' }} flex items-center gap-4 px-5 py-3.5 rounded-xl transition-all duration-300 font-['Manrope'] font-bold text-sm tracking-wide" href="{{ route('admin.refunds') }}">
                <span class="material-symbols-outlined text-[20px]" {!! request()->routeIs('admin.refunds') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' !!}>payments</span>
                <span>Refunds</span>
            </a>
            <a class="{{ request()->routeIs('admin.reschedules') ? 'bg-[#e3c281] text-[#082717] shadow-lg shadow-[#e3c281]/20' : 'text-white/60 hover:bg-white/10 hover:text-white' }} flex items-center gap-4 px-5 py-3.5 rounded-xl transition-all duration-300 font-['Manrope'] font-bold text-sm tracking-wide" href="{{ route('admin.reschedules') }}">
                <span class="material-symbols-outlined text-[20px]" {!! request()->routeIs('admin.reschedules') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' !!}>event_repeat</span>
                <span>Reschedules</span>
            </a>
            <a class="{{ request()->routeIs('admin.email_logs') ? 'bg-[#e3c281] text-[#082717] shadow-lg shadow-[#e3c281]/20' : 'text-white/60 hover:bg-white/10 hover:text-white' }} flex items-center gap-4 px-5 py-3.5 rounded-xl transition-all duration-300 font-['Manrope'] font-bold text-sm tracking-wide" href="{{ route('admin.email_logs') }}">
                <span class="material-symbols-outlined text-[20px]" {!! request()->routeIs('admin.email_logs') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' !!}>mark_email_read</span>
                <span>Email Logs</span>
            </a>
        </nav>
        <div class="pt-6 mt-auto">
            <div class="flex items-center gap-4 p-4 bg-white/5 rounded-xl border border-white/10">
                <img class="w-11 h-11 rounded-full object-cover border-2 border-[#e3c281]/50 shadow-md shadow-[#e3c281]/10" alt="Admin Avatar" src="{{ asset('images/avatar_admin_female.png') }}"/>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-[#e3c281]">{{ Auth::user()->name ?? 'Admin' }}</p>
                    <p class="text-xs font-semibold text-white/90 mt-0.5">{{ Auth::user()->email ?? 'admin@hotel.com' }}</p>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full mt-4 py-3.5 text-xs font-bold uppercase tracking-widest text-white bg-error/80 border border-error rounded-xl hover:bg-error transition-all flex items-center justify-center gap-2 shadow-lg shadow-error/10">
                    <span class="material-symbols-outlined text-[16px]">logout</span>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Dynamic Content -->
    @yield('content')

    <!-- Floating Help Button (Contextual Support) -->

    <script>
        function toggleAdminMobileMenu() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-mobile-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
</body>
</html>
