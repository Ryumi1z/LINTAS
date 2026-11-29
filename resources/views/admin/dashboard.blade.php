@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Admin / Dashboard')
@section('page_title', 'Dashboard Admin')

@section('content')
    @php
        $hour = (int) now()->format('H');
        $greeting = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
        $pendingBookings = \App\Models\VisitBooking::where('status','pending')->count();
    @endphp

    {{-- Greeting Banner --}}
    <div class="rounded-2xl bg-gradient-to-br from-[#0F172A] to-[#064E3B] p-6 mb-6 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10"
             style="background-image: radial-gradient(circle at 80% 50%, rgba(16,185,129,0.4) 0px, transparent 55%), radial-gradient(#334155 1px, transparent 1px); background-size: 100% 100%, 24px 24px;"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="text-xs text-[#94A3B8] font-mono uppercase tracking-widest">{{ now()->isoFormat('dddd, D MMMM Y') }}</div>
                <h2 class="text-xl font-bold text-white mt-1">{{ $greeting }}, {{ explode(' ', auth()->user()->name)[0] }}!</h2>
                <p class="text-sm text-[#94A3B8] mt-1">Panel administrasi LINTAS — SMK Wikrama Bogor.</p>
            </div>
            @if ($pendingBookings > 0)
                <a href="{{ route('admin.bookings.index') }}"
                   class="inline-flex items-center gap-2 bg-[#F59E0B] hover:bg-[#D97706] text-white rounded-xl px-4 py-2.5 text-sm font-semibold transition-colors whitespace-nowrap">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                    </svg>
                    {{ $pendingBookings }} Pengajuan Menunggu
                </a>
            @else
                <div class="inline-flex items-center gap-2 bg-[#ECFDF5]/20 text-[#6EE7B7] rounded-xl px-4 py-2.5 text-sm font-medium">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                    </svg>
                    Semua pengajuan diproses
                </div>
            @endif
        </div>
    </div>

    {{-- Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @php
            $metrics = [
                [
                    'label' => 'Topik Kunjungan',
                    'count' => $counts['topics'],
                    'link'  => route('admin.topics.index'),
                    'link_text' => 'Kelola Topik',
                    'accent' => '#059669',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>',
                ],
                [
                    'label' => 'Lokasi Sekolah',
                    'count' => $counts['locations'],
                    'link'  => route('admin.locations.index'),
                    'link_text' => 'Kelola Lokasi',
                    'accent' => '#3B82F6',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>',
                ],
                [
                    'label' => 'Sesi Kunjungan',
                    'count' => $counts['visit_sessions'],
                    'link'  => route('admin.visit-sessions.index'),
                    'link_text' => 'Kelola Sesi',
                    'accent' => '#8B5CF6',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                ],
                [
                    'label' => 'Tanggal Diblokir',
                    'count' => $counts['blocked_dates'],
                    'link'  => route('admin.blocked-dates.index'),
                    'link_text' => 'Kelola Blokir',
                    'accent' => '#EF4444',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>',
                ],
            ];
        @endphp

        @foreach ($metrics as $m)
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200"
                 style="border-top: 3px solid {{ $m['accent'] }};">
                <div class="flex items-center justify-between mb-3">
                    <div class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">{{ $m['label'] }}</div>
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: {{ $m['accent'] }}15;">
                        <svg class="w-4 h-4" fill="none" stroke="{{ $m['accent'] }}" viewBox="0 0 24 24">{!! $m['icon'] !!}</svg>
                    </div>
                </div>
                <div class="text-3xl font-bold font-mono tabular-nums text-[#0F172A]">{{ $m['count'] }}</div>
                <a href="{{ $m['link'] }}"
                   class="inline-flex items-center gap-1 text-xs font-medium mt-3 transition-colors"
                   style="color: {{ $m['accent'] }};">
                    {{ $m['link_text'] }}
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Quick Action: Antrean --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-sm font-semibold text-[#0F172A]">Antrean Pengajuan Kunjungan</h3>
            <p class="text-xs text-[#64748B] mt-1">
                Terdapat <span class="font-semibold text-[#F59E0B]">{{ $pendingBookings }} pengajuan</span> yang menunggu verifikasi dan persetujuan.
            </p>
        </div>
        <a href="{{ route('admin.bookings.index') }}"
           class="inline-flex items-center gap-2 bg-[#0F172A] hover:bg-[#1E293B] text-white rounded-xl px-4 py-2.5 text-sm font-medium transition-colors whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Buka Antrean Pengajuan
        </a>
    </div>
@endsection
