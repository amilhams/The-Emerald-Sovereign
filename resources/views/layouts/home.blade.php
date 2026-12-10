<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}"/>
    <title>@yield('title', 'The Emerald Sovereign — Luxury Sanctuary Hotel')</title>
    <meta name="description" content="@yield('meta_description', 'The Emerald Sovereign offers a serene luxury sanctuary with curated suites, private villas, and bespoke hospitality. Book your stay directly.')"/>
    <meta name="robots" content="@yield('meta_robots', 'index, follow')"/>
    <link rel="canonical" href="@yield('canonical_url', url()->current())"/>

    <!-- Open Graph -->
    <meta property="og:site_name" content="The Emerald Sovereign"/>
    <meta property="og:type" content="@yield('og_type', 'website')"/>
    <meta property="og:title" content="@yield('title', 'The Emerald Sovereign — Luxury Sanctuary Hotel')"/>
    <meta property="og:description" content="@yield('meta_description', 'The Emerald Sovereign offers a serene luxury sanctuary with curated suites, private villas, and bespoke hospitality. Book your stay directly.')"/>
    <meta property="og:url" content="@yield('canonical_url', url()->current())"/>
    <meta property="og:image" content="@yield('og_image', asset('images/the-emerald-sovereign-canopy-suite.jpg'))"/>

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:title" content="@yield('title', 'The Emerald Sovereign — Luxury Sanctuary Hotel')"/>
    <meta name="twitter:description" content="@yield('meta_description', 'The Emerald Sovereign offers a serene luxury sanctuary with curated suites, private villas, and bespoke hospitality. Book your stay directly.')"/>
    <meta name="twitter:image" content="@yield('og_image', asset('images/the-emerald-sovereign-canopy-suite.jpg'))"/>

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Hotel",
        "name": "The Emerald Sovereign",
        "description": "The Emerald Sovereign offers a serene luxury sanctuary with curated suites, private villas, and bespoke hospitality.",
        "url": "{{ url('/') }}",
        "image": "{{ asset('images/the-emerald-sovereign-canopy-suite.jpg') }}",
        "priceRange": "$$$"
    }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;400;500;700;800&amp;family=Plus+Jakarta+Sans:wght@300;400;500;600&amp;display=swap" rel="stylesheet"/>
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
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fbf9f5;
            color: #1b1c1a;
        }
        h1, h2, h3, .font-headline {
            font-family: 'Manrope', sans-serif;
        }
    </style>
</head>
<body class="bg-background text-on-surface">
    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')
</body>
</html>
