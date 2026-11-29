@extends('layouts.app')

@section('title', 'Check-in & Kalung Tamu')
@section('breadcrumb', 'Operasional Tamu / Check-in & Kalung Tamu')
@section('page_title', 'Check-in & Kalung Identitas Tamu')

@section('content')

    {{-- ── Filter Form ── --}}
    <form method="GET" action="{{ route('petugas.check-in.index') }}"
          class="bg-white border border-[#E2E8F0] rounded-2xl p-5 mb-5 flex flex-wrap items-end gap-4 shadow-sm">
        <div class="flex-1 min-w-[200px]">
            <label for="q" class="block text-[11px] font-semibold uppercase tracking-widest text-[#64748B] mb-1.5">
                Cari Kode / Instansi / PIC
            </label>
            <input id="q" name="q" type="text" value="{{ $search ?? '' }}"
                   placeholder="LNT-... atau nama instansi"
                   class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-xs text-[#0F172A] focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/10 outline-none transition">
        </div>
        <div>
            <label for="date" class="block text-[11px] font-semibold uppercase tracking-widest text-[#64748B] mb-1.5">
                Tanggal Kunjungan
            </label>
            <input id="date" name="date" type="date" value="{{ $date }}"
                   class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-xs font-mono text-[#0F172A] focus:border-[#059669] outline-none transition">
        </div>
        <div>
            <label for="check_status" class="block text-[11px] font-semibold uppercase tracking-widest text-[#64748B] mb-1.5">
                Status Kehadiran
            </label>
            <select id="check_status" name="check_status"
                    class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-xs text-[#0F172A] focus:border-[#059669] outline-none transition">
                <option value="all"         {{ $checkStatus === 'all'         ? 'selected' : '' }}>Semua (Approved)</option>
                <option value="waiting"     {{ $checkStatus === 'waiting'     ? 'selected' : '' }}>Belum Check-in</option>
                <option value="checked_in"  {{ $checkStatus === 'checked_in'  ? 'selected' : '' }}>Sedang Berkunjung</option>
                <option value="checked_out" {{ $checkStatus === 'checked_out' ? 'selected' : '' }}>Sudah Check-out</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#0F172A] px-4 py-2 text-xs font-semibold text-white hover:bg-[#1E293B] cursor-pointer transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Tampilkan
            </button>
            @if ($date !== '' || ($search ?? '') !== '' || $checkStatus !== 'all')
                <a href="{{ route('petugas.check-in.index') }}"
                   class="inline-flex items-center rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2 text-xs font-medium text-[#475569] hover:bg-[#F8FAFC] transition-colors">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- ── Table ── --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-semibold uppercase tracking-widest text-[#64748B]">
                    <th class="px-5 py-3.5">Kode &amp; Sesi</th>
                    <th class="px-5 py-3.5">Pemohon / Instansi</th>
                    <th class="px-5 py-3.5">Kalung Tamu</th>
                    <th class="px-5 py-3.5">Waktu Masuk / Keluar</th>
                    <th class="px-5 py-3.5 text-right">Aksi Resepsionis</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0] text-sm">
                @forelse ($bookings as $booking)
                    @php
                        $rowAccent = $booking->checked_out_at !== null
                            ? '' // selesai - normal
                            : ($booking->checked_in_at !== null
                                ? 'border-l-4 border-l-[#3B82F6]'  // sedang berkunjung
                                : 'border-l-4 border-l-[#F59E0B]'); // belum check-in
                    @endphp
                    <tr class="hover:bg-[#F8FAFC] transition-colors {{ $rowAccent }}">
                        <td class="px-5 py-4 align-top">
                            <div class="font-mono text-xs font-bold text-[#0F172A]">{{ $booking->booking_code }}</div>
                            <div class="text-xs font-mono text-[#64748B] mt-0.5">{{ $booking->visit_date?->format('d/m/Y') }}</div>
                            <div class="text-[11px] text-[#94A3B8]">{{ $booking->visitSession?->session_name }}</div>
                        </td>
                        <td class="px-5 py-4 align-top">
                            <div class="font-semibold text-[#0F172A] text-sm">{{ $booking->institution_name }}</div>
                            <div class="text-xs text-[#64748B] mt-0.5">PIC: {{ $booking->pic_name }}</div>
                            <div class="text-[11px] font-mono text-[#94A3B8]">{{ $booking->participant_count }} orang</div>
                        </td>
                        <td class="px-5 py-4 align-top">
                            @if ($booking->badge_code)
                                <span class="inline-flex items-center gap-1.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 py-1.5 text-xs font-mono font-bold text-[#0F172A]">
                                    <svg class="w-3 h-3 text-[#059669]" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $booking->badge_code }}
                                </span>
                            @else
                                <span class="text-xs text-[#94A3B8]">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 align-top">
                            <div class="text-xs font-mono text-[#475569]">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[#94A3B8]">In:</span>
                                    <span class="font-semibold text-[#059669]">{{ $booking->checked_in_at?->format('H:i') ?? '—' }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 mt-0.5">
                                    <span class="text-[#94A3B8]">Out:</span>
                                    <span class="font-semibold text-[#EF4444]">{{ $booking->checked_out_at?->format('H:i') ?? '—' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 align-top text-right">
                            @if ($booking->checked_in_at === null)
                                <form method="POST" action="{{ route('petugas.check-in.store', $booking) }}"
                                      class="inline-flex items-center gap-2">
                                    @csrf
                                    <input type="text" name="badge_code" required placeholder="KALUNG-01"
                                           class="w-28 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-2.5 py-1.5 text-xs font-mono uppercase text-[#0F172A] focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/10 outline-none transition">
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 rounded-xl bg-[#059669] hover:bg-[#047857] px-3 py-1.5 text-xs font-semibold text-white cursor-pointer transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Check-in
                                    </button>
                                </form>
                            @elseif ($booking->checked_out_at === null)
                                <form method="POST" action="{{ route('petugas.check-out.store', $booking) }}" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#FEF2F2] hover:border-[#FECACA] hover:text-[#991B1B] px-3 py-1.5 text-xs font-semibold text-[#475569] cursor-pointer transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        Check-out
                                    </button>
                                </form>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-xl px-2.5 py-1.5 text-[11px] font-semibold bg-[#F1F5F9] text-[#64748B] border border-[#E2E8F0]">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                                    </svg>
                                    Selesai
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-[#F1F5F9] flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-[#94A3B8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </div>
                            <div class="text-sm font-semibold text-[#0F172A]">Tidak ada data kunjungan</div>
                            <p class="text-xs text-[#64748B] mt-1">Tidak ada jadwal berstatus Approved yang sesuai filter.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Legend --}}
    <div class="mt-4 flex flex-wrap items-center gap-4 text-xs text-[#64748B]">
        <div class="flex items-center gap-1.5">
            <div class="w-3 h-3 rounded-full bg-[#F59E0B]"></div>
            <span>Belum Check-in</span>
        </div>
        <div class="flex items-center gap-1.5">
            <div class="w-3 h-3 rounded-full bg-[#3B82F6]"></div>
            <span>Sedang Berkunjung</span>
        </div>
        <div class="flex items-center gap-1.5">
            <div class="w-3 h-3 rounded-full bg-[#64748B]"></div>
            <span>Sudah Check-out</span>
        </div>
    </div>
@endsection
