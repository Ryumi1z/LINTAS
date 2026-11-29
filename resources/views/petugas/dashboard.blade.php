@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('breadcrumb', 'Petugas / Dashboard')
@section('page_title', 'Dashboard Resepsionis')

@section('content')
    @php
        $hour = (int) now()->format('H');
        $greeting = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
        $todayApproved = \App\Models\VisitBooking::where('status','approved')
            ->whereDate('visit_date', today())->count();
        $todayCheckedIn = \App\Models\VisitBooking::where('status','approved')
            ->whereDate('visit_date', today())
            ->whereNotNull('checked_in_at')
            ->whereNull('checked_out_at')
            ->count();
    @endphp

    {{-- Greeting Banner --}}
    <div class="rounded-2xl bg-gradient-to-br from-[#0F172A] to-[#1E3A5F] p-6 mb-6 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10"
             style="background-image: radial-gradient(circle at 80% 50%, rgba(59,130,246,0.4) 0px, transparent 55%), radial-gradient(#334155 1px, transparent 1px); background-size: 100% 100%, 24px 24px;"></div>
        <div class="relative z-10">
            <div class="text-xs text-[#94A3B8] font-mono uppercase tracking-widest">{{ now()->isoFormat('dddd, D MMMM Y') }}</div>
            <h2 class="text-xl font-bold text-white mt-1">{{ $greeting }}, {{ explode(' ', auth()->user()->name)[0] }}!</h2>
            <p class="text-sm text-[#94A3B8] mt-1">Resepsionis aktif — siap menyambut tamu hari ini.</p>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5" style="border-top: 3px solid #059669;">
            <div class="text-xs font-semibold uppercase tracking-wider text-[#64748B] mb-2">Tamu Hari Ini (Approved)</div>
            <div class="text-3xl font-bold font-mono text-[#0F172A]">{{ $todayApproved }}</div>
            <div class="text-xs text-[#64748B] mt-1">kunjungan dijadwalkan hari ini</div>
        </div>
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5" style="border-top: 3px solid #3B82F6;">
            <div class="text-xs font-semibold uppercase tracking-wider text-[#64748B] mb-2">Sedang Berkunjung</div>
            <div class="text-3xl font-bold font-mono text-[#0F172A]">{{ $todayCheckedIn }}</div>
            <div class="text-xs text-[#64748B] mt-1">tamu aktif di lingkungan sekolah</div>
        </div>
    </div>

    {{-- Quick Action --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-sm font-semibold text-[#0F172A]">Check-in &amp; Kalung Identitas Tamu</h3>
            <p class="text-xs text-[#64748B] mt-1">
                Proses kedatangan tamu berstatus <span class="font-semibold text-[#059669]">Approved</span>, serah terima kalung, dan catat waktu check-out.
            </p>
        </div>
        <a href="{{ route('petugas.check-in.index') }}"
           class="inline-flex items-center gap-2 bg-[#0F172A] hover:bg-[#1E293B] text-white rounded-xl px-4 py-2.5 text-sm font-medium transition-colors whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            Buka Check-in
        </a>
    </div>
@endsection
