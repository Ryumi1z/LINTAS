<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LINTAS') — SMK Wikrama Bogor</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-wikrama.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;1,14..32,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        obsidian: { DEFAULT: '#0F172A', light: '#1E293B' },
                        emerald: { DEFAULT: '#059669', light: '#10B981', subtle: '#ECFDF5', border: '#A7F3D0' },
                    },
                    animation: {
                        'fade-up': 'fadeUp 0.5s cubic-bezier(0.16,1,0.3,1) forwards',
                        'pulse-dot': 'pulseDot 2s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeUp: {
                            '0%': { opacity: '0', transform: 'translateY(14px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        pulseDot: {
                            '0%,100%': { transform: 'scale(1)', opacity: '1' },
                            '50%': { transform: 'scale(1.4)', opacity: '0.6' },
                        }
                    }
                },
            },
        }
    </script>
    <style>
        /* ── Scroll & base ── */
        html { scroll-behavior: smooth; }
        body { -webkit-font-smoothing: antialiased; }

        /* ── Hero Building Background with Scrim Gradient ── */
        .hero-building {
            position: relative;
            background-color: #0B1120;
            background-image: 
                linear-gradient(90deg, rgba(9, 14, 26, 0.88) 0%, rgba(9, 14, 26, 0.78) 42%, rgba(11, 20, 36, 0.52) 80%, rgba(9, 14, 26, 0.65) 100%),
                linear-gradient(180deg, rgba(15, 23, 42, 0.25) 0%, transparent 40%, rgba(248, 250, 252, 0.95) 96%, #F8FAFC 100%),
                url('{{ asset('images/mewah.png') }}');
            background-size: cover;
            background-position: center right;
            background-repeat: no-repeat;
        }

        /* ── Text Shadow for High Contrast over Photography ── */
        .hero-text-shadow {
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.65), 0 1px 3px rgba(0, 0, 0, 0.8);
        }
        .hero-subtext-shadow {
            text-shadow: 0 1px 8px rgba(0, 0, 0, 0.55);
        }

        /* ── Dot grid hero background (fallback/subtle) ── */
        .hero-mesh {
            background-color: #F8FAFC;
            background-image:
                radial-gradient(circle at 20% 10%, rgba(5,150,105,0.07) 0px, transparent 55%),
                radial-gradient(circle at 80% 80%, rgba(15,23,42,0.05) 0px, transparent 55%),
                radial-gradient(#E2E8F0 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 24px 24px;
        }

        /* ── Entrance animation ── */
        .reveal-up {
            opacity: 0;
            transform: translateY(16px);
            transition: opacity 0.55s cubic-bezier(0.16,1,0.3,1), transform 0.55s cubic-bezier(0.16,1,0.3,1);
        }
        .reveal-up.is-visible { opacity: 1; transform: translateY(0); }
        .reveal-up[data-delay="100"] { transition-delay: 0.10s; }
        .reveal-up[data-delay="200"] { transition-delay: 0.20s; }
        .reveal-up[data-delay="300"] { transition-delay: 0.30s; }
        .reveal-up[data-delay="400"] { transition-delay: 0.40s; }
        .reveal-up[data-delay="500"] { transition-delay: 0.50s; }

        /* ── Button micro-interaction ── */
        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center;
            background: #0F172A; color: #fff; border-radius: 8px;
            padding: 10px 20px; font-size: 13px; font-weight: 500;
            transition: background 0.15s, transform 0.12s;
            cursor: pointer; text-decoration: none;
        }
        .btn-primary:hover { background: #1E293B; transform: translateY(-1px); }
        .btn-primary:active { transform: scale(0.98); }

        .btn-secondary {
            display: inline-flex; align-items: center; justify-content: center;
            background: #fff; color: #0F172A; border-radius: 8px;
            border: 1px solid #E2E8F0; padding: 10px 20px; font-size: 13px; font-weight: 500;
            transition: background 0.15s, border-color 0.15s, transform 0.12s;
            cursor: pointer; text-decoration: none;
        }
        .btn-secondary:hover { background: #F8FAFC; border-color: #CBD5E1; transform: translateY(-1px); }
        .btn-secondary:active { transform: scale(0.98); }

        /* ── Card hover lift ── */
        .card-lift {
            transition: box-shadow 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
        }
        .card-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(15,23,42,0.08);
            border-color: #CBD5E1;
        }

        /* ── Status dot pulse ── */
        .status-pulse { animation: pulseDot 2s ease-in-out infinite; }

        /* ── Topbar active nav underline ── */
        .nav-active {
            color: #0F172A;
            position: relative;
        }
        .nav-active::after {
            content: ''; position: absolute; bottom: -20px; left: 0; right: 0;
            height: 2px; background: #059669; border-radius: 2px;
        }

        /* ── Stepper connector ── */
        .step-connector {
            flex: 1; height: 1px; background: linear-gradient(90deg, #CBD5E1, #E2E8F0); min-width: 20px;
        }
    </style>
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] font-sans flex flex-col">

    {{-- Topbar --}}
    <header class="bg-[#FFFFFF]/95 border-b border-[#E2E8F0]/80 sticky top-0 z-50 backdrop-blur-md shadow-xs transition-colors">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('public.landing') }}" class="flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor" class="h-8 w-8 object-contain transition-transform duration-200 group-hover:scale-105">
                <div>
                    <span class="text-sm font-semibold tracking-tight text-[#0F172A]">LINTAS</span>
                    <span class="hidden sm:inline-block text-xs text-[#64748B] border-l border-[#E2E8F0] ml-2 pl-2">
                        SMK Wikrama Bogor
                    </span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm">
                <a href="{{ route('public.landing') }}"
                   class="relative pb-1 {{ request()->routeIs('public.landing') ? 'nav-active font-medium' : 'text-[#64748B] hover:text-[#0F172A] transition-colors' }}">
                    Beranda
                </a>
                <a href="{{ route('public.landing') }}#topik-rute"
                   class="text-[#64748B] hover:text-[#0F172A] transition-colors">
                    Topik &amp; Rute
                </a>
                <a href="{{ route('public.track') }}"
                   class="relative pb-1 {{ request()->routeIs('public.track') ? 'nav-active font-medium' : 'text-[#64748B] hover:text-[#0F172A] transition-colors' }}">
                    Cek Status
                </a>
            </nav>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('login') }}" class="btn-secondary !py-2 !px-3.5 !text-xs !rounded-md">
                    Login Internal
                </a>
                <a href="{{ route('public.booking.create') }}" class="btn-primary !py-2 !px-3.5 !text-xs !rounded-md bg-[#059669] hover:bg-[#047857]">
                    Ajukan Kunjungan
                </a>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-[#0F172A] mt-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2.5 mb-2">
                        <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo" class="h-7 w-7 object-contain opacity-90">
                        <span class="text-sm font-semibold text-white">LINTAS</span>
                    </div>
                    <p class="text-xs text-[#94A3B8] leading-relaxed">
                        Layanan Integrasi Tamu &amp; Studi Banding<br>
                        SMK Wikrama Bogor — Jl. Raya Wangun, Sindangsari, Bogor Timur
                    </p>
                </div>
                <div class="text-right">
                    <div class="text-xs text-[#64748B] font-mono">&copy; {{ date('Y') }} SMK Wikrama Bogor</div>
                    <div class="text-[11px] text-[#475569] mt-1">Hak cipta dilindungi</div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Staggered reveal on scroll
        document.addEventListener('DOMContentLoaded', function () {
            const els = document.querySelectorAll('.reveal-up');
            if (!('IntersectionObserver' in window)) {
                els.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.07 });
            els.forEach(el => observer.observe(el));
        });
    </script>
</body>
</html>
