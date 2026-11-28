@extends('layouts.guest')

@section('title', 'Layanan Integrasi Tamu & Studi Banding')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-[#FFFFFF] border-b border-[#E4E4E7]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-16 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center rounded border border-[#E4E4E7] bg-[#FAFAFA] px-2.5 py-1 text-[11px] font-medium uppercase tracking-wider text-[#52525B] mb-5">
                    SMK Wikrama Bogor
                </div>
                <h1 class="text-3xl sm:text-4xl font-semibold tracking-tight text-[#09090B] leading-tight">
                    Layanan Integrasi Tamu &amp; Studi Banding Terjadwal.
                </h1>
                <p class="mt-4 text-base text-[#52525B] max-w-2xl leading-relaxed">
                    Ajukan kunjungan studi banding instansi atau keperluan tamu umum secara daring tanpa perlu membuat akun. Pantau persetujuan dan jadwal kunjungan Anda cukup dengan Kode Booking.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('public.booking.create') }}"
                       class="rounded-md bg-[#09090B] px-5 py-2.5 text-sm font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors">
                        Ajukan Kunjungan Baru
                    </a>
                    <a href="#topik-rute"
                       class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-5 py-2.5 text-sm font-medium text-[#09090B] hover:bg-[#FAFAFA] transition-colors">
                        Lihat Topik &amp; Rute
                    </a>
                </div>
            </div>

            {{-- Kotak Pelacakan Cepat Kode Booking --}}
            <div class="lg:col-span-5">
                <div class="rounded-md border border-[#E4E4E7] bg-[#FAFAFA] p-6">
                    <h2 class="text-sm font-semibold text-[#09090B]">Pelacakan Cepat Kode Booking</h2>
                    <p class="text-xs text-[#71717A] mt-1">
                        Masukkan kode booking Anda (contoh: <span class="font-mono text-[#09090B]">LNT-{{ date('Ymd') }}-001</span>) untuk melihat status persetujuan.
                    </p>

                    <form method="GET" action="{{ route('public.track') }}" class="mt-4 space-y-3">
                        <input
                            type="text"
                            name="code"
                            required
                            placeholder="LNT-YYYYMMDD-XXX"
                            class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3.5 py-2.5 text-sm font-mono uppercase text-[#09090B] placeholder:text-[#A1A1AA] focus:border-[#09090B] focus:outline-none"
                        >
                        <button type="submit"
                                class="w-full rounded-md bg-[#09090B] px-4 py-2.5 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors cursor-pointer">
                            Cek Status Kunjungan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Alur Singkat 3 Langkah --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-px bg-[#E4E4E7] border border-[#E4E4E7] rounded-md overflow-hidden">
            <div class="bg-[#FFFFFF] p-6">
                <div class="text-xs font-mono text-[#71717A]">01</div>
                <h3 class="text-sm font-semibold text-[#09090B] mt-2">Pengajuan Daring</h3>
                <p class="text-xs text-[#52525B] mt-1.5 leading-relaxed">
                    Pilih mode Studi Banding (minimal H-7 &amp; surat PDF) atau Tamu Umum, lalu pilih sesi yang tersedia.
                </p>
            </div>
            <div class="bg-[#FFFFFF] p-6">
                <div class="text-xs font-mono text-[#71717A]">02</div>
                <h3 class="text-sm font-semibold text-[#09090B] mt-2">Verifikasi &amp; Penjadwalan</h3>
                <p class="text-xs text-[#52525B] mt-1.5 leading-relaxed">
                    Tim Humas SMK Wikrama Bogor meninjau pengajuan dan menetapkan status persetujuan atau alasan penolakan.
                </p>
            </div>
            <div class="bg-[#FFFFFF] p-6">
                <div class="text-xs font-mono text-[#71717A]">03</div>
                <h3 class="text-sm font-semibold text-[#09090B] mt-2">Pelacakan &amp; Kehadiran</h3>
                <p class="text-xs text-[#52525B] mt-1.5 leading-relaxed">
                    Pantau status kapan saja menggunakan Kode Booking dan tunjukkan saat kedatangan di resepsionis.
                </p>
            </div>
        </div>
    </section>

    {{-- Katalog Topik Studi Banding Aktif --}}
    <section id="topik-rute" class="max-w-6xl mx-auto px-4 sm:px-6 pb-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg font-semibold tracking-tight text-[#09090B]">Katalog Topik &amp; Rute Studi Banding</h2>
                <p class="text-xs text-[#71717A] mt-1">Referensi topik aktif beserta estimasi durasi dan urutan lokasi kunjungan.</p>
            </div>
            <a href="{{ route('public.booking.create') }}" class="text-xs font-medium text-[#09090B] underline underline-offset-4">
                Ajukan Studi Banding &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse ($topics as $topic)
                <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs text-[#71717A]">
                            <span>{{ $topic->category }}</span>
                            <span class="font-mono tabular-nums text-[#09090B]">{{ $topic->estimated_minutes }} mnt</span>
                        </div>
                        <h3 class="text-base font-semibold text-[#09090B] mt-2">{{ $topic->name }}</h3>
                        @if ($topic->description)
                            <p class="text-xs text-[#52525B] mt-2 leading-relaxed">{{ $topic->description }}</p>
                        @endif
                    </div>

                    <div class="mt-5 pt-4 border-t border-[#E4E4E7]">
                        <div class="text-[11px] font-medium uppercase tracking-wider text-[#71717A] mb-2">Rekomendasi Rute</div>
                        @if ($topic->locations->isNotEmpty())
                            <div class="flex flex-wrap items-center gap-1.5 text-xs">
                                @foreach ($topic->locations as $loc)
                                    <span class="inline-flex items-center rounded border border-[#E4E4E7] bg-[#FAFAFA] px-2 py-0.5 text-[#09090B]">
                                        <span class="font-mono text-[#71717A] mr-1">{{ $loc->pivot->step_order }}.</span>
                                        {{ $loc->name }}
                                    </span>
                                    @if (! $loop->last)
                                        <span class="text-[#A1A1AA]">&rarr;</span>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <span class="text-xs text-[#71717A]">Rute menyusul</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-3 bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-8 text-center text-sm text-[#71717A]">
                    Belum ada topik studi banding yang aktif saat ini.
                </div>
            @endforelse
        </div>
    </section>
@endsection
