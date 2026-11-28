@extends('layouts.app')

@section('title', 'Check-in & Kalung Tamu')
@section('breadcrumb', 'Operasional Tamu / Check-in & Kalung Tamu')
@section('page_title', 'Check-in & Kalung Identitas Tamu')

@section('content')
    <form method="GET" action="{{ route('petugas.check-in.index') }}" class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-5 mb-5 flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[200px]">
            <label for="q" class="block text-[11px] font-medium uppercase tracking-wider text-[#71717A] mb-1">Cari Kode / Instansi / PIC</label>
            <input id="q" name="q" type="text" value="{{ $search ?? '' }}" placeholder="LNT-... atau nama instansi"
                   class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs text-[#09090B]">
        </div>
        <div>
            <label for="date" class="block text-[11px] font-medium uppercase tracking-wider text-[#71717A] mb-1">Tanggal Kunjungan (Opsional)</label>
            <input id="date" name="date" type="date" value="{{ $date }}"
                   class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs font-mono text-[#09090B]">
        </div>
        <div>
            <label for="check_status" class="block text-[11px] font-medium uppercase tracking-wider text-[#71717A] mb-1">Status Kehadiran</label>
            <select id="check_status" name="check_status" class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs text-[#09090B]">
                <option value="all" {{ $checkStatus === 'all' ? 'selected' : '' }}>Semua (Approved)</option>
                <option value="waiting" {{ $checkStatus === 'waiting' ? 'selected' : '' }}>Belum Check-in</option>
                <option value="checked_in" {{ $checkStatus === 'checked_in' ? 'selected' : '' }}>Sedang Berkunjung</option>
                <option value="checked_out" {{ $checkStatus === 'checked_out' ? 'selected' : '' }}>Sudah Check-out</option>
            </select>
        </div>
        <button type="submit"
                class="rounded-md bg-[#09090B] px-4 py-1.5 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] cursor-pointer">
            Tampilkan
        </button>
        @if ($date !== '' || ($search ?? '') !== '' || $checkStatus !== 'all')
            <a href="{{ route('petugas.check-in.index') }}"
               class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA]">
                Reset
            </a>
        @endif
    </form>

    <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-medium uppercase tracking-wider text-[#71717A]">
                    <th class="px-5 py-3">Kode &amp; Sesi</th>
                    <th class="px-5 py-3">Pemohon / Instansi</th>
                    <th class="px-5 py-3">Kalung Tamu</th>
                    <th class="px-5 py-3">Waktu Masuk / Keluar</th>
                    <th class="px-5 py-3 text-right">Aksi Resepsionis</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E4E4E7] text-sm">
                @forelse ($bookings as $booking)
                    <tr class="hover:bg-[#FAFAFA]">
                        <td class="px-5 py-3.5 align-top">
                            <div class="font-mono text-xs font-medium text-[#09090B]">{{ $booking->booking_code }}</div>
                            <div class="text-xs font-mono text-[#52525B] mt-0.5">{{ $booking->visit_date?->format('d/m/Y') }}</div>
                            <div class="text-xs text-[#71717A]">{{ $booking->visitSession?->session_name }}</div>
                        </td>
                        <td class="px-5 py-3.5 align-top">
                            <div class="font-medium text-[#09090B]">{{ $booking->institution_name }}</div>
                            <div class="text-xs text-[#71717A]">PIC: {{ $booking->pic_name }} ({{ $booking->participant_count }} org)</div>
                        </td>
                        <td class="px-5 py-3.5 align-top font-mono text-xs text-[#09090B]">
                            {{ $booking->badge_code ?? '—' }}
                        </td>
                        <td class="px-5 py-3.5 align-top font-mono tabular-nums text-xs text-[#52525B]">
                            <div>In: {{ $booking->checked_in_at?->format('H:i') ?? '—' }}</div>
                            <div>Out: {{ $booking->checked_out_at?->format('H:i') ?? '—' }}</div>
                        </td>
                        <td class="px-5 py-3.5 align-top text-right">
                            @if ($booking->checked_in_at === null)
                                <form method="POST" action="{{ route('petugas.check-in.store', $booking) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    <input type="text" name="badge_code" required placeholder="KALUNG-01"
                                           class="w-28 rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-2.5 py-1 text-xs font-mono uppercase text-[#09090B] focus:border-[#09090B] focus:outline-none">
                                    <button type="submit"
                                            class="rounded-md bg-[#09090B] px-3 py-1 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] cursor-pointer">
                                        Check-in
                                    </button>
                                </form>
                            @elseif ($booking->checked_out_at === null)
                                <form method="POST" action="{{ route('petugas.check-out.store', $booking) }}" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA] cursor-pointer">
                                        Check-out
                                    </button>
                                </form>
                            @else
                                <span class="inline-flex items-center rounded px-2 py-0.5 text-[11px] font-medium bg-[#FAFAFA] text-[#71717A] border border-[#E4E4E7]">
                                    Selesai
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-[#71717A]">
                            Tidak ada jadwal kunjungan berstatus Approved pada tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
