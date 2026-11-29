@extends('layouts.guest')

@section('title', 'Layanan Integrasi Tamu & Studi Banding')

@section('content')

    {{-- ══════════════════ HERO ══════════════════ --}}
    <section class="hero-building border-b border-[#E2E8F0] overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center relative z-10">

            {{-- Left: Headline --}}
            <div class="lg:col-span-7">
                <div class="reveal-up inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/15 px-3.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-emerald-300 backdrop-blur-md shadow-sm mb-5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse shadow-xs"></span>
                    SMK Wikrama Bogor
                </div>
                <h1 class="reveal-up text-4xl sm:text-5xl font-bold tracking-tight text-white leading-[1.15] hero-text-shadow" data-delay="100">
                    Layanan Integrasi<br>
                    <span class="text-emerald-400">Tamu &amp; Studi</span><br>
                    Banding Terjadwal.
                </h1>
                <p class="reveal-up mt-5 text-base sm:text-lg text-slate-200 max-w-xl leading-relaxed hero-subtext-shadow font-normal" data-delay="200">
                    Ajukan kunjungan studi banding instansi atau keperluan tamu umum secara daring tanpa perlu membuat akun.
                    Pantau persetujuan hanya dengan <span class="font-semibold text-white underline decoration-emerald-400/60 underline-offset-4">Kode Booking</span> unik Anda.
                </p>

                <div class="reveal-up mt-8 flex flex-wrap items-center gap-3.5" data-delay="300">
                    <a href="{{ route('public.booking.create') }}" class="btn-primary !bg-emerald-600 hover:!bg-emerald-500 !text-white !border !border-emerald-400/40 !shadow-lg !shadow-emerald-950/40">
                        Ajukan Kunjungan Baru
                        <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="#topik-rute" class="btn-secondary !bg-slate-900/80 hover:!bg-slate-900 !text-white !border-white/25 backdrop-blur-md !shadow-md">
                        Lihat Topik &amp; Rute
                    </a>
                </div>
            </div>

            {{-- Right: Quick Track --}}
            <div class="lg:col-span-5 reveal-up" data-delay="200">
                <div class="bg-white/95 backdrop-blur-md border border-white/60 rounded-2xl p-6 sm:p-7 shadow-2xl card-lift ring-1 ring-black/5">
                    <div class="flex items-center gap-2 mb-1.5">
                        <div class="w-7 h-7 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <h2 class="text-sm font-bold text-[#0F172A] tracking-tight">Pelacakan Kode Booking</h2>
                    </div>
                    <p class="text-xs text-[#64748B] mb-4.5 leading-relaxed">
                        Masukkan kode booking (contoh: <span class="font-mono font-semibold text-[#0F172A] bg-[#F1F5F9] px-1.5 py-0.5 rounded border border-[#E2E8F0]">LNT-{{ date('Ymd') }}-001</span>) untuk memantau status secara instan.
                    </p>
                    <form method="GET" action="{{ route('public.track') }}" class="space-y-3.5">
                        <div>
                            <input
                                type="text" name="code" required
                                placeholder="LNT-YYYYMMDD-XXX"
                                class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm font-mono uppercase text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#059669] focus:ring-3 focus:ring-[#059669]/15 outline-none transition shadow-xs"
                            >
                        </div>
                        <button type="submit" class="btn-primary w-full !justify-center !bg-[#059669] hover:!bg-[#047857] !shadow-md !shadow-emerald-900/20 !font-semibold">
                            Cek Status Kunjungan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════ 3-STEP HOW IT WORKS ══════════════════ --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-14">
        <div class="text-center mb-10 reveal-up">
            <div class="text-xs font-semibold uppercase tracking-widest text-[#64748B] mb-2">Alur Pengajuan</div>
            <h2 class="text-2xl font-bold tracking-tight text-[#0F172A]">Tiga Langkah Mudah</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $steps = [
                    [
                        'num' => '01',
                        'title' => 'Pengajuan Daring',
                        'desc' => 'Pilih mode Studi Banding (H-3 + surat PDF) atau Tamu Umum, lalu tentukan sesi yang tersedia.',
                        'accent' => '#059669',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>',
                    ],
                    [
                        'num' => '02',
                        'title' => 'Verifikasi & Penjadwalan',
                        'desc' => 'Tim Humas SMK Wikrama Bogor meninjau pengajuan dan memberikan keputusan persetujuan atau penolakan.',
                        'accent' => '#3B82F6',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                    ],
                    [
                        'num' => '03',
                        'title' => 'Pelacakan & Kehadiran',
                        'desc' => 'Pantau status kapan saja menggunakan Kode Booking dan tunjukkan saat kedatangan di resepsionis.',
                        'accent' => '#8B5CF6',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>',
                    ],
                ];
            @endphp

            @foreach ($steps as $i => $step)
                <div class="reveal-up bg-white border border-[#E2E8F0] rounded-2xl p-6 card-lift" data-delay="{{ ($i+1)*100 }}">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: {{ $step['accent'] }}15;">
                            <svg class="w-5 h-5" fill="none" stroke="{{ $step['accent'] }}" viewBox="0 0 24 24">{!! $step['icon'] !!}</svg>
                        </div>
                        <span class="text-2xl font-bold font-mono text-[#E2E8F0]">{{ $step['num'] }}</span>
                    </div>
                    <h3 class="text-sm font-bold text-[#0F172A] mb-2">{{ $step['title'] }}</h3>
                    <p class="text-xs text-[#475569] leading-relaxed">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ══════════════════ TOPIC CATALOG ══════════════════ --}}
    <section id="topik-rute" class="max-w-6xl mx-auto px-4 sm:px-6 pb-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div class="reveal-up">
                <div class="text-xs font-semibold uppercase tracking-widest text-[#64748B] mb-1">Katalog</div>
                <h2 class="text-2xl font-bold tracking-tight text-[#0F172A]">Topik &amp; Rute Studi Banding</h2>
                <p class="text-sm text-[#64748B] mt-1">Referensi topik aktif beserta estimasi durasi dan urutan lokasi kunjungan.</p>
            </div>
            <a href="{{ route('public.booking.create') }}"
               class="reveal-up inline-flex items-center gap-1.5 text-sm font-semibold text-[#059669] hover:text-[#047857] transition-colors">
                Ajukan Studi Banding
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($topics as $i => $topic)
                <div class="reveal-up bg-white border border-[#E2E8F0] rounded-2xl p-5 flex flex-col card-lift" data-delay="{{ min($i*100, 400) }}">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="inline-flex items-center rounded-full bg-[#F1F5F9] border border-[#E2E8F0] px-2.5 py-1 text-[11px] font-medium text-[#475569]">
                            {{ $topic->category }}
                        </span>
                        <span class="text-xs font-mono font-semibold text-[#059669] bg-[#ECFDF5] px-2 py-0.5 rounded-full">
                            {{ $topic->estimated_minutes }} mnt
                        </span>
                    </div>
                    <h3 class="text-base font-bold text-[#0F172A] mb-2">{{ $topic->name }}</h3>
                    @if ($topic->description)
                        <p class="text-xs text-[#475569] leading-relaxed mb-4">{{ $topic->description }}</p>
                    @endif

                    <div class="mt-auto pt-4 border-t border-[#E2E8F0]">
                        <div class="text-[10px] font-semibold uppercase tracking-widest text-[#94A3B8] mb-2">Rekomendasi Rute</div>
                        @if ($topic->locations->isNotEmpty())
                            <div class="flex flex-wrap items-center gap-1.5">
                                @foreach ($topic->locations as $loc)
                                    <div class="flex items-center gap-1">
                                        <span class="inline-flex items-center gap-1 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-2 py-1 text-[11px] text-[#0F172A]">
                                            <span class="font-mono font-bold text-[#059669] text-[10px]">{{ $loc->pivot->step_order }}</span>
                                            {{ $loc->name }}
                                        </span>
                                        @if (!$loop->last)
                                            <svg class="w-3 h-3 text-[#CBD5E1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <span class="text-xs text-[#94A3B8] italic">Rute menyusul</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-3 bg-white border border-[#E2E8F0] rounded-2xl p-12 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-[#F1F5F9] flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-[#94A3B8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                    </div>
                    <div class="text-sm font-semibold text-[#0F172A]">Belum ada topik aktif</div>
                    <p class="text-xs text-[#64748B] mt-1">Topik studi banding akan ditampilkan di sini setelah dikonfigurasi admin.</p>
                </div>
            @endforelse
        </div>
    </section>

@endsection
