<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — LINTAS SMK Wikrama Bogor</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-wikrama.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','sans-serif'],mono:['JetBrains Mono','monospace']}}}}</script>
    <style>
        body { -webkit-font-smoothing: antialiased; }

        /* ── Sidebar nav items ── */
        .nav-item {
            display: flex; align-items: center; gap: 8px;
            padding: 7px 10px; font-size: 13px; border-radius: 7px;
            transition: background 0.15s, color 0.15s, border-color 0.15s;
            color: #475569; text-decoration: none;
            border-left: 2px solid transparent;
        }
        .nav-item:hover { background: #F1F5F9; color: #0F172A; }
        .nav-item.active {
            background: #ECFDF5; color: #065F46;
            border-left-color: #059669; font-weight: 500;
        }

        /* ── Page entrance ── */
        .page-enter {
            opacity: 0; transform: translateY(8px);
            animation: pageEnter 0.35s cubic-bezier(0.16,1,0.3,1) forwards;
        }
        @keyframes pageEnter { to { opacity:1; transform:translateY(0); } }

        /* ── Flash message ── */
        .flash-success {
            background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46;
        }
        .flash-error {
            background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B;
        }

        /* ── Topbar ── */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #E2E8F0;
        }

        /* ── Pending badge ── */
        .pending-badge {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 18px; height: 18px; border-radius: 9px;
            background: #F59E0B; color: #fff; font-size: 10px; font-weight: 600;
            padding: 0 5px;
        }
    </style>
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] font-sans">
<div class="flex min-h-screen">

    {{-- ═══════════════════════════════
         FIXED SIDEBAR (240px)
    ══════════════════════════════════ --}}
    <aside class="w-[240px] shrink-0 bg-[#FFFFFF] border-r border-[#E2E8F0] flex flex-col justify-between fixed inset-y-0 left-0 z-20">
        <div class="overflow-y-auto">
            {{-- Brand --}}
            <div class="px-5 py-5 border-b border-[#E2E8F0] flex items-center gap-3">
                <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo" class="h-8 w-8 object-contain flex-shrink-0">
                <div>
                    <div class="text-sm font-bold tracking-tight text-[#0F172A]">LINTAS</div>
                    <div class="text-[11px] text-[#64748B] mt-0.5">SMK Wikrama Bogor</div>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="p-3 space-y-5">
                <div>
                    <div class="px-2.5 mb-1.5 text-[10px] font-semibold uppercase tracking-widest text-[#94A3B8]">
                        Utama
                    </div>
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('petugas.dashboard') }}"
                       class="nav-item {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Dashboard
                    </a>
                </div>

                @if (auth()->user()->role === 'admin')
                    <div>
                        <div class="px-2.5 mb-1.5 text-[10px] font-semibold uppercase tracking-widest text-[#94A3B8]">
                            Operasional
                        </div>
                        <div class="space-y-0.5">
                            <a href="{{ route('admin.bookings.index') }}"
                               class="nav-item {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <span class="flex-1">Antrean Pengajuan</span>
                                @php
                                    $pendingCount = \App\Models\VisitBooking::where('status','pending')->count();
                                @endphp
                                @if ($pendingCount > 0)
                                    <span class="pending-badge">{{ $pendingCount > 99 ? '99+' : $pendingCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('admin.history.index') }}"
                               class="nav-item {{ request()->routeIs('admin.history.*') ? 'active' : '' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Riwayat &amp; Log
                            </a>
                        </div>
                    </div>

                    <div>
                        <div class="px-2.5 mb-1.5 text-[10px] font-semibold uppercase tracking-widest text-[#94A3B8]">
                            Master Data
                        </div>
                        <div class="space-y-0.5">
                            <a href="{{ route('admin.topics.index') }}"
                               class="nav-item {{ request()->routeIs('admin.topics.*') ? 'active' : '' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                          d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                Topik &amp; Rute
                            </a>
                            <a href="{{ route('admin.locations.index') }}"
                               class="nav-item {{ request()->routeIs('admin.locations.*') ? 'active' : '' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Lokasi Sekolah
                            </a>
                            <a href="{{ route('admin.visit-sessions.index') }}"
                               class="nav-item {{ request()->routeIs('admin.visit-sessions.*') ? 'active' : '' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Sesi Kunjungan
                            </a>
                            <a href="{{ route('admin.blocked-dates.index') }}"
                               class="nav-item {{ request()->routeIs('admin.blocked-dates.*') ? 'active' : '' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                          d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                </svg>
                                Tanggal Blokir
                            </a>
                        </div>
                    </div>
                @endif

                @if (auth()->user()->role === 'petugas')
                    <div>
                        <div class="px-2.5 mb-1.5 text-[10px] font-semibold uppercase tracking-widest text-[#94A3B8]">
                            Operasional Tamu
                        </div>
                        <a href="{{ route('petugas.check-in.index') }}"
                           class="nav-item {{ request()->routeIs('petugas.check-in.*') ? 'active' : '' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Check-in &amp; Kalung Tamu
                        </a>
                    </div>
                @endif
            </nav>
        </div>

        {{-- User Info & Logout --}}
        <div class="p-4 border-t border-[#E2E8F0] bg-white">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 rounded-full bg-[#0F172A] flex items-center justify-center flex-shrink-0">
                    <span class="text-white text-xs font-semibold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-semibold text-[#0F172A] truncate">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] font-mono uppercase text-[#64748B] mt-0.5">{{ auth()->user()->role }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-1.5 text-xs font-medium text-[#475569] hover:bg-[#FEF2F2] hover:border-[#FECACA] hover:text-[#991B1B] transition-colors cursor-pointer">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- ═══════════════════════════════
         MAIN CONTENT AREA
    ══════════════════════════════════ --}}
    <div class="flex-1 pl-[240px] flex flex-col min-w-0">
        {{-- Topbar --}}
        <header class="topbar px-8 py-4 flex items-center justify-between sticky top-0 z-10">
            <div>
                <div class="text-xs text-[#94A3B8]">
                    @yield('breadcrumb', 'Dashboard')
                </div>
                <h1 class="text-base font-bold tracking-tight text-[#0F172A] mt-0.5">
                    @yield('page_title', 'Dashboard')
                </h1>
            </div>
            <div class="flex items-center gap-3">
                @yield('header_actions')
            </div>
        </header>

        {{-- Page Body --}}
        <main class="flex-1 p-8 page-enter">
            @if (session('success'))
                <div class="mb-5 rounded-xl flash-success px-4 py-3 text-sm flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#059669] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <span class="text-[11px] font-semibold uppercase tracking-wide text-[#059669]">Berhasil</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl flash-error px-4 py-3 text-sm flex items-center justify-between gap-3">
                    <span>{{ session('error') }}</span>
                    <span class="text-[11px] font-semibold uppercase tracking-wide text-[#991B1B]">Gagal</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl flash-error px-4 py-3 text-sm">
                    <div class="font-semibold mb-1">Terdapat kesalahan input:</div>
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
