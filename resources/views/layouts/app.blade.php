<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — LINTAS SMK Wikrama Bogor</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-wikrama.png') }}">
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
<body class="min-h-screen bg-[#FAFAFA] text-[#09090B] font-sans antialiased">
    <div class="flex min-h-screen">
        {{-- Fixed Left Sidebar (240px) --}}
        <aside class="w-[240px] shrink-0 bg-[#FFFFFF] border-r border-[#E4E4E7] flex flex-col justify-between fixed inset-y-0 left-0 z-20">
            <div>
                {{-- Brand --}}
                <div class="px-5 py-5 border-b border-[#E4E4E7] flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor" class="h-7 w-7 shrink-0">
                    <div>
                        <div class="text-sm font-semibold tracking-tight text-[#09090B]">LINTAS</div>
                        <div class="text-xs text-[#71717A] mt-0.5">SMK Wikrama Bogor</div>
                    </div>
                </div>

                {{-- Navigation --}}
                <nav class="p-3 space-y-6">
                    <div>
                        <div class="px-2.5 mb-1.5 text-[11px] font-medium uppercase tracking-wider text-[#71717A]">
                            Utama
                        </div>
                        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('petugas.dashboard') }}"
                           class="flex items-center px-2.5 py-2 text-sm rounded-md transition-colors {{ request()->routeIs('*.dashboard') ? 'bg-[#09090B] text-[#FFFFFF] font-medium' : 'text-[#52525B] hover:bg-[#FAFAFA] hover:text-[#09090B]' }}">
                            Dashboard
                        </a>
                    </div>

                    @if (auth()->user()->role === 'admin')
                        <div>
                            <div class="px-2.5 mb-1.5 text-[11px] font-medium uppercase tracking-wider text-[#71717A]">
                                Operasional Kunjungan
                            </div>
                            <div class="space-y-0.5">
                                <a href="{{ route('admin.bookings.index') }}"
                                   class="flex items-center px-2.5 py-2 text-sm rounded-md transition-colors {{ request()->routeIs('admin.bookings.*') ? 'bg-[#09090B] text-[#FFFFFF] font-medium' : 'text-[#52525B] hover:bg-[#FAFAFA] hover:text-[#09090B]' }}">
                                    Antrean Pengajuan
                                </a>
                                <a href="{{ route('admin.history.index') }}"
                                   class="flex items-center px-2.5 py-2 text-sm rounded-md transition-colors {{ request()->routeIs('admin.history.*') ? 'bg-[#09090B] text-[#FFFFFF] font-medium' : 'text-[#52525B] hover:bg-[#FAFAFA] hover:text-[#09090B]' }}">
                                    Riwayat &amp; Log Status
                                </a>
                            </div>
                        </div>

                        <div>
                            <div class="px-2.5 mb-1.5 text-[11px] font-medium uppercase tracking-wider text-[#71717A]">
                                Master Data
                            </div>
                            <div class="space-y-0.5">
                                <a href="{{ route('admin.topics.index') }}"
                                   class="flex items-center px-2.5 py-2 text-sm rounded-md transition-colors {{ request()->routeIs('admin.topics.*') ? 'bg-[#09090B] text-[#FFFFFF] font-medium' : 'text-[#52525B] hover:bg-[#FAFAFA] hover:text-[#09090B]' }}">
                                    Topik &amp; Rute Kunjungan
                                </a>
                                <a href="{{ route('admin.locations.index') }}"
                                   class="flex items-center px-2.5 py-2 text-sm rounded-md transition-colors {{ request()->routeIs('admin.locations.*') ? 'bg-[#09090B] text-[#FFFFFF] font-medium' : 'text-[#52525B] hover:bg-[#FAFAFA] hover:text-[#09090B]' }}">
                                    Lokasi Sekolah
                                </a>
                                <a href="{{ route('admin.visit-sessions.index') }}"
                                   class="flex items-center px-2.5 py-2 text-sm rounded-md transition-colors {{ request()->routeIs('admin.visit-sessions.*') ? 'bg-[#09090B] text-[#FFFFFF] font-medium' : 'text-[#52525B] hover:bg-[#FAFAFA] hover:text-[#09090B]' }}">
                                    Sesi Kunjungan
                                </a>
                                <a href="{{ route('admin.blocked-dates.index') }}"
                                   class="flex items-center px-2.5 py-2 text-sm rounded-md transition-colors {{ request()->routeIs('admin.blocked-dates.*') ? 'bg-[#09090B] text-[#FFFFFF] font-medium' : 'text-[#52525B] hover:bg-[#FAFAFA] hover:text-[#09090B]' }}">
                                    Tanggal Blokir
                                </a>
                            </div>
                        </div>
                    @endif

                    @if (auth()->user()->role === 'petugas')
                        <div>
                            <div class="px-2.5 mb-1.5 text-[11px] font-medium uppercase tracking-wider text-[#71717A]">
                                Operasional Tamu
                            </div>
                            <a href="{{ route('petugas.check-in.index') }}"
                               class="flex items-center px-2.5 py-2 text-sm rounded-md transition-colors {{ request()->routeIs('petugas.check-in.*') ? 'bg-[#09090B] text-[#FFFFFF] font-medium' : 'text-[#52525B] hover:bg-[#FAFAFA] hover:text-[#09090B]' }}">
                                Check-in &amp; Kalung Tamu
                            </a>
                        </div>
                    @endif
                </nav>
            </div>

            {{-- User Info & Logout --}}
            <div class="p-4 border-t border-[#E4E4E7]">
                <div class="mb-3">
                    <div class="text-sm font-medium text-[#09090B] truncate">{{ auth()->user()->name }}</div>
                    <div class="text-xs font-mono uppercase text-[#71717A] mt-0.5">{{ auth()->user()->role }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA] transition-colors cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 pl-[240px] flex flex-col min-w-0">
            {{-- Topbar --}}
            <header class="bg-[#FFFFFF] border-b border-[#E4E4E7] px-8 py-4 flex items-center justify-between">
                <div>
                    <div class="text-xs text-[#71717A]">
                        @yield('breadcrumb', 'Admin / Dashboard')
                    </div>
                    <h1 class="text-lg font-semibold tracking-tight text-[#09090B] mt-0.5">
                        @yield('page_title', 'Dashboard')
                    </h1>
                </div>
                <div>
                    @yield('header_actions')
                </div>
            </header>

            {{-- Page Body --}}
            <main class="flex-1 p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-4 py-3 text-sm text-[#09090B] flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <span class="text-xs font-mono uppercase text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded">Berhasil</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 flex items-center justify-between">
                        <span>{{ session('error') }}</span>
                        <span class="text-xs font-mono uppercase text-red-700">Gagal</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <div class="font-medium mb-1">Terdapat kesalahan input:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
