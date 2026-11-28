@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('breadcrumb', 'Petugas / Dashboard')
@section('page_title', 'Dashboard Petugas Resepsionis')

@section('content')
    <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-semibold text-[#09090B]">Operasional Resepsionis</h2>
            <p class="text-xs text-[#71717A] mt-1">
                Kelola kedatangan tamu berstatus Approved, serah terima kalung identitas, serta pencatatan waktu check-in dan check-out.
            </p>
        </div>
        <a href="{{ route('petugas.check-in.index') }}"
           class="inline-flex items-center rounded-md bg-[#09090B] px-4 py-2 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors whitespace-nowrap">
            Buka Check-in &amp; Kalung Tamu &rarr;
        </a>
    </div>
@endsection
