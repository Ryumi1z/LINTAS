<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LINTAS') — SMK Wikrama Bogor</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/wikrama-logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                },
            },
        }
    </script>
</head>
<body class="min-h-screen bg-[#FAFAFA] text-[#09090B] font-sans antialiased flex flex-col">
    {{-- Topbar --}}
    <header class="bg-[#FFFFFF] border-b border-[#E4E4E7] sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('public.landing') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/wikrama-logo.svg') }}" alt="Logo SMK Wikrama Bogor" class="h-7 w-7">
                <span class="text-sm font-semibold tracking-tight text-[#09090B]">LINTAS</span>
                <span class="hidden sm:inline-block text-xs text-[#71717A] border-l border-[#E4E4E7] pl-2.5">
                    SMK Wikrama Bogor
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm">
                <a href="{{ route('public.landing') }}"
                   class="{{ request()->routeIs('public.landing') ? 'text-[#09090B] font-medium' : 'text-[#71717A] hover:text-[#09090B]' }}">
                    Beranda
                </a>
                <a href="{{ route('public.landing') }}#topik-rute"
                   class="text-[#71717A] hover:text-[#09090B]">
                    Topik &amp; Rute
                </a>
                <a href="{{ route('public.track') }}"
                   class="{{ request()->routeIs('public.track') ? 'text-[#09090B] font-medium' : 'text-[#71717A] hover:text-[#09090B]' }}">
                    Cek Status
                </a>
            </nav>

            <div class="flex items-center gap-2.5 relative z-10">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA] transition-colors cursor-pointer">
                    Login Internal
                </a>
                <a href="{{ route('public.booking.create') }}"
                   class="inline-flex items-center rounded-md bg-[#09090B] px-3.5 py-1.5 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors cursor-pointer">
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
    <footer class="bg-[#FFFFFF] border-t border-[#E4E4E7] mt-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-[#71717A]">
            <div>
                <span class="font-medium text-[#09090B]">LINTAS — Layanan Integrasi Tamu &amp; Studi Banding</span>
                <p class="mt-1">SMK Wikrama Bogor, Jl. Raya Wangun, Sindangsari, Bogor Timur, Kota Bogor.</p>
            </div>
            <div class="font-mono">
                &copy; {{ date('Y') }} SMK Wikrama Bogor
            </div>
        </div>
    </footer>
</body>
</html>
