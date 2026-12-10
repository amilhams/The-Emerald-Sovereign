<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Admin Sign In | The Sanctuary</title>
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
                        "display": ["Manrope"],
                        "body": ["Plus Jakarta Sans"],
                        "label": ["Plus Jakarta Sans"]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fbf9f5; }
        h1, h2, h3, h4, .brand-font, .font-display, .font-headline { font-family: 'Manrope', sans-serif; }
    </style>
</head>
<body class="flex flex-col min-h-screen text-on-surface">
    @include('components.navbar')

    <!-- Main Content Canvas -->
    <main class="flex-grow flex items-center justify-center pt-8 pb-12 px-6">
        <div class="w-full max-w-6xl grid grid-cols-1 md:grid-cols-2 bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm">
            <!-- Visual Side -->
            <div class="hidden md:block relative min-h-[600px]">
                <img class="absolute inset-0 w-full h-full object-cover" alt="Luxurious estate interior" src="{{ asset('images/the-emerald-sovereign-luxury-suite-interior.jpg') }}"/>
                <div class="absolute inset-0 bg-primary-container/20 backdrop-multiply"></div>
                <div class="absolute bottom-12 left-12 right-12 text-on-primary">
                    <p class="font-display italic text-2xl mb-2 opacity-90">"The art of living well is the art of being present."</p>
                    <p class="font-label text-[10px] uppercase tracking-[0.2em] opacity-60">Heritage Collection — No. 04</p>
                </div>
            </div>

            <!-- Form Side -->
            <div class="flex flex-col justify-center p-6 sm:p-12 md:p-24 bg-surface-container-lowest">
                <div class="max-w-sm mx-auto w-full">
                    <header class="mb-12">
                        <span class="font-label text-[10px] uppercase tracking-[0.3em] text-on-surface-variant mb-4 block">Administrative Portal</span>
                        <h1 class="font-display text-4xl text-primary mb-2 tracking-tight">Admin Access</h1>
                        <p class="text-on-surface-variant font-body text-sm leading-relaxed">Enter your administrative credentials to access the estate management console.</p>
                    </header>
                    <form method="POST" action="/admin/login" class="space-y-10">
                        @csrf
                        <!-- Guest Name Field -->
                        <div class="space-y-6">
                            <div class="relative group space-y-2">
                                <label class="font-['Manrope'] text-[10px] uppercase tracking-[0.2em] text-[#082717] font-bold" for="admin_id">Admin Name/ID</label>
                                <div class="bg-surface-container-high p-4 rounded-xl border border-outline-variant/30 focus-within:border-[#e3c281] focus-within:ring-2 focus-within:ring-[#e3c281]/30 transition-all flex items-center gap-3">
                                    <span class="material-symbols-outlined text-[#082717]/50" data-icon="badge">badge</span>
                                    <input class="w-full bg-transparent border-none p-0 focus:ring-0 text-[#082717] placeholder-[#082717]/30 font-body text-sm font-semibold" id="admin_id" name="username" placeholder="Enter your Admin ID" type="text" required autocomplete="username"/>
                                </div>
                            </div>
                            <div class="relative group space-y-2">
                                <label class="font-['Manrope'] text-[10px] uppercase tracking-[0.2em] text-[#082717] font-bold" for="passkey">Passkey</label>
                                <div class="bg-surface-container-high p-4 rounded-xl border border-outline-variant/30 focus-within:border-[#e3c281] focus-within:ring-2 focus-within:ring-[#e3c281]/30 transition-all flex items-center gap-3">
                                    <span class="material-symbols-outlined text-[#082717]/50" data-icon="lock">lock</span>
                                    <input class="w-full bg-transparent border-none p-0 focus:ring-0 text-[#082717] placeholder-[#082717]/30 font-body text-sm font-semibold" id="passkey" name="password" placeholder="••••••••" type="password" required autocomplete="current-password"/>
                                </div>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <div class="pt-6">
                            @if ($errors->any())
                                <div class="mb-4 text-error text-xs font-bold uppercase tracking-wider bg-error/10 p-4 rounded-xl border border-error/20 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-sm" data-icon="error">error</span>
                                    {{ $errors->first('username') }}
                                </div>
                            @endif
                            <button class="w-full bg-[#082717] text-[#e3c281] py-4 rounded-xl font-['Manrope'] font-bold tracking-widest uppercase text-xs hover:bg-[#0a301c] active:scale-[0.98] transition-all shadow-xl shadow-[#082717]/20 flex items-center justify-center gap-2" type="submit">
                                Sign In Securely
                                <span class="material-symbols-outlined text-sm" data-icon="arrow_forward">arrow_forward</span>
                            </button>
                        </div>
                    </form>
                    <footer class="mt-16 text-center">
                        <p class="text-[11px] font-body text-on-surface-variant/60 leading-loose">
                            By continuing, you acknowledge our high-standard <a class="underline decoration-tertiary-fixed-dim/40 hover:decoration-tertiary-fixed-dim transition-all" href="#">Privacy Heritage</a> and <a class="underline decoration-tertiary-fixed-dim/40 hover:decoration-tertiary-fixed-dim transition-all" href="#">Digital Terms</a>.
                        </p>
                    </footer>
                </div>
            </div>
        </div>
    </main>

    <x-footer />
</body>
</html>
