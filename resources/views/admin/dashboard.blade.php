@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Admin / Dashboard')
@section('page_title', 'Dashboard Admin')

@section('content')
    <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md">
        <div class="px-6 py-4 border-b border-[#E4E4E7]">
            <h2 class="text-sm font-semibold text-[#09090B]">Ringkasan Data Master</h2>
            <p class="text-xs text-[#71717A] mt-0.5">Status konfigurasi master untuk operasional layanan tamu LINTAS.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#E4E4E7]">
            <div class="p-6">
                <div class="text-xs font-medium uppercase tracking-wider text-[#71717A]">Topik Kunjungan</div>
                <div class="text-2xl font-semibold font-mono tabular-nums text-[#09090B] mt-2">{{ $counts['topics'] }}</div>
                <a href="{{ route('admin.topics.index') }}" class="inline-block text-xs text-[#71717A] hover:text-[#09090B] mt-3 underline underline-offset-4">
                    Kelola Topik &rarr;
                </a>
            </div>

            <div class="p-6">
                <div class="text-xs font-medium uppercase tracking-wider text-[#71717A]">Lokasi Sekolah</div>
                <div class="text-2xl font-semibold font-mono tabular-nums text-[#09090B] mt-2">{{ $counts['locations'] }}</div>
                <a href="{{ route('admin.locations.index') }}" class="inline-block text-xs text-[#71717A] hover:text-[#09090B] mt-3 underline underline-offset-4">
                    Kelola Lokasi &rarr;
                </a>
            </div>

            <div class="p-6">
                <div class="text-xs font-medium uppercase tracking-wider text-[#71717A]">Sesi Kunjungan</div>
                <div class="text-2xl font-semibold font-mono tabular-nums text-[#09090B] mt-2">{{ $counts['visit_sessions'] }}</div>
                <a href="{{ route('admin.visit-sessions.index') }}" class="inline-block text-xs text-[#71717A] hover:text-[#09090B] mt-3 underline underline-offset-4">
                    Kelola Sesi &rarr;
                </a>
            </div>

            <div class="p-6">
                <div class="text-xs font-medium uppercase tracking-wider text-[#71717A]">Tanggal Blokir</div>
                <div class="text-2xl font-semibold font-mono tabular-nums text-[#09090B] mt-2">{{ $counts['blocked_dates'] }}</div>
                <a href="{{ route('admin.blocked-dates.index') }}" class="inline-block text-xs text-[#71717A] hover:text-[#09090B] mt-3 underline underline-offset-4">
                    Kelola Tanggal &rarr;
                </a>
            </div>
        </div>
    </div>
@endsection
