<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ $title ?? 'RentHub - Marketplace Rental Terpercaya' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "background": "#f9faf6",
                        "primary": "#00160c",
                        "primary-container": "#012d1d",
                        "on-primary": "#ffffff",
                        "on-primary-fixed": "#002114",
                        "primary-fixed": "#c0edd4",
                        "primary-fixed-dim": "#a5d0b8",
                        "on-primary-fixed-variant": "#264e3c",
                        "on-primary-container": "#6d9681",
                        "secondary": "#006399",
                        "secondary-container": "#7ec2fd",
                        "secondary-fixed": "#cde5ff",
                        "secondary-fixed-dim": "#95ccff",
                        "on-secondary": "#ffffff",
                        "on-secondary-container": "#004f7b",
                        "on-secondary-fixed": "#001d32",
                        "on-secondary-fixed-variant": "#004a75",
                        "tertiary": "#001605",
                        "tertiary-container": "#002e10",
                        "tertiary-fixed": "#66ff8e",
                        "tertiary-fixed-dim": "#44e275",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-container": "#00a44a",
                        "on-tertiary-fixed": "#002109",
                        "on-tertiary-fixed-variant": "#005322",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "on-error": "#ffffff",
                        "on-error-container": "#93000a",
                        "surface": "#f9faf6",
                        "surface-dim": "#dadad7",
                        "surface-bright": "#f9faf6",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f3f4f0",
                        "surface-container": "#eeeeeb",
                        "surface-container-high": "#e8e8e5",
                        "surface-container-highest": "#e2e3e0",
                        "surface-variant": "#e2e3e0",
                        "on-surface": "#1a1c1a",
                        "on-surface-variant": "#414844",
                        "outline": "#717973",
                        "outline-variant": "#c1c8c2",
                        "inverse-surface": "#2f312f",
                        "inverse-primary": "#a5d0b8",
                        "inverse-on-surface": "#f0f1ee"
                    },
                    borderRadius: {
                        DEFAULT: "0.125rem",
                        lg: "0.25rem",
                        xl: "0.5rem",
                        full: "0.75rem"
                    },
                    spacing: {
                        "container-max": "1280px",
                        gutter: "24px",
                        xs: "4px",
                        sm: "8px",
                        md: "16px",
                        base: "4px",
                        lg: "24px",
                        xl: "48px"
                    },
                    fontFamily: {
                        "headline-lg": ["Montserrat", "sans-serif"],
                        "headline-md": ["Montserrat", "sans-serif"],
                        "headline-sm": ["Montserrat", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "label-md": ["Inter", "sans-serif"],
                        "label-sm": ["Inter", "sans-serif"],
                        "display-lg": ["Montserrat", "sans-serif"],
                        "display-lg-mobile": ["Montserrat", "sans-serif"]
                    },
                    fontSize: {
                        "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "800"}],
                        "display-lg-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "800"}]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; vertical-align: middle; }
        .scale-98-active:active { transform: scale(0.98); }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0px 4px 12px rgba(1, 45, 29, 0.08); }
        .backdrop-blur-md { backdrop-filter: blur(12px); }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #c1c8c2; border-radius: 10px; }
        .modal-enter { animation: fadeIn 0.3s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .checkmark-animate { animation: scaleIn 0.4s ease-out 0.2s both; }
        @keyframes scaleIn { from { transform: scale(0); } to { transform: scale(1); } }
        .recommended-badge { animation: pulse-glow 2s ease-in-out infinite; }
        @keyframes pulse-glow { 0%, 100% { box-shadow: 0 0 8px rgba(0, 99, 153, 0.3); } 50% { box-shadow: 0 0 20px rgba(0, 99, 153, 0.6); } }
    </style>
    @yield('styles')
</head>
<body class="bg-background text-on-surface font-body-md">
    @yield('content')

    <footer class="bg-primary-container text-on-primary-container border-t border-on-primary-container/10">
        <div class="w-full py-xl px-gutter max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start gap-lg">
            <div class="max-w-sm">
                <h2 class="font-headline-md text-headline-md font-extrabold text-on-primary-container">RentHub</h2>
                <p class="text-body-md opacity-80 mb-md">Marketplace rental lokal nomor satu di Banjarmasin. Aman, terpercaya, dan mendukung ekonomi sirkular lokal.</p>
                <p class="text-label-sm font-label-sm">c 2026 RentHub. Terpercaya & Lokal.</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-2 gap-xl">
                <div>
                    <h4 class="font-bold mb-md text-label-md">Layanan</h4>
                    <ul class="space-y-xs text-label-sm">
                        <li><a class="hover:text-tertiary-fixed transition-colors" href="#">Tentang Kami</a></li>
                        <li><a class="hover:text-tertiary-fixed transition-colors" href="#">Cara Kerja</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-md text-label-md">Bantuan</h4>
                    <ul class="space-y-xs text-label-sm">
                        <li><a class="hover:text-tertiary-fixed transition-colors" href="#">Pusat Bantuan</a></li>
                        <li><a class="hover:text-tertiary-fixed transition-colors" href="#">Syarat & Ketentuan</a></li>
                        <li><a class="hover:text-tertiary-fixed transition-colors" href="#">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
            <div class="flex flex-col gap-sm">
                <h4 class="font-bold mb-md text-label-md">Ikuti Kami</h4>
                <div class="flex gap-sm">
                    <div class="w-8 h-8 rounded-full bg-on-primary-container/20 flex items-center justify-center cursor-pointer hover:bg-on-primary-container/40 hover:scale-110 active:scale-90 transition-all"><span class="material-symbols-outlined text-xs">public</span></div>
                    <div class="w-8 h-8 rounded-full bg-on-primary-container/20 flex items-center justify-center cursor-pointer hover:bg-on-primary-container/40 hover:scale-110 active:scale-90 transition-all"><span class="material-symbols-outlined text-xs">camera_alt</span></div>
                    <div class="w-8 h-8 rounded-full bg-on-primary-container/20 flex items-center justify-center cursor-pointer hover:bg-on-primary-container/40 hover:scale-110 active:scale-90 transition-all"><span class="material-symbols-outlined text-xs">send</span></div>
                </div>
            </div>
        </div>
    </footer>

    @yield('scripts')
    @stack('scripts')
</body>
</html>