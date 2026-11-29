@extends('layouts.app')

@section('title', 'Detail Pengajuan ' . $booking->booking_code)
@section('breadcrumb', 'Operasional / Antrean Pengajuan / ' . $booking->booking_code)
@section('page_title', 'Detail Pengajuan: ' . $booking->booking_code)

@section('header_actions')
    <div class="flex items-center gap-2">
        @if ($booking->status === 'approved')
            <a href="{{ route('public.booking.pdf', $booking->booking_code) }}"
               class="inline-flex items-center gap-1.5 rounded-xl bg-[#059669] hover:bg-[#047857] px-3.5 py-2 text-xs font-semibold text-white transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Cetak Bukti PDF
            </a>
        @endif
        <a href="{{ route('admin.bookings.index') }}"
           class="inline-flex items-center rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2 text-xs font-medium text-[#475569] hover:bg-[#F8FAFC] transition-colors">
            &larr; Kembali ke Antrean
        </a>
    </div>
@endsection

@section('content')
    @php
        $statusMap = [
            'approved' => ['bg' => 'bg-[#ECFDF5]', 'border' => 'border-[#A7F3D0]', 'text' => 'text-[#065F46]', 'dot' => 'bg-[#059669]', 'label' => 'Approved'],
            'rejected' => ['bg' => 'bg-[#FEF2F2]', 'border' => 'border-[#FECACA]', 'text' => 'text-[#991B1B]', 'dot' => 'bg-[#EF4444]', 'label' => 'Rejected'],
            'pending'  => ['bg' => 'bg-[#FFFBEB]', 'border' => 'border-[#FDE68A]', 'text' => 'text-[#92400E]', 'dot' => 'bg-[#F59E0B] animate-pulse', 'label' => 'Pending'],
        ];
        $st = $statusMap[$booking->status] ?? $statusMap['pending'];
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Detail Utama --}}
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-sm">
                <div class="px-6 py-4 border-b border-[#E2E8F0] bg-[#F8FAFC] flex items-center justify-between">
                    <div>
                        <div class="text-[11px] font-semibold uppercase tracking-widest text-[#94A3B8]">Kode Booking</div>
                        <div class="text-lg font-mono font-bold text-[#0F172A] mt-0.5">{{ $booking->booking_code }}</div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full border {{ $st['border'] }} {{ $st['bg'] }} px-3 py-1 text-xs font-semibold {{ $st['text'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $st['dot'] }}"></span>
                        {{ $st['label'] }}
                    </span>
                </div>

                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                    <div>
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8]">Jenis Kunjungan</div>
                        <div class="font-semibold text-[#0F172A] mt-1">{{ $booking->visit_type === 'studi_banding' ? 'Studi Banding' : 'Tamu Umum' }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8]">Instansi / Asal</div>
                        <div class="font-semibold text-[#0F172A] mt-1">
                            {{ $booking->institution_name }}
                            <span class="font-normal text-[#64748B]">({{ $booking->institution_category }})</span>
                        </div>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8]">Penanggung Jawab (PIC)</div>
                        <div class="font-medium text-[#0F172A] mt-1">
                            {{ $booking->pic_name }} &middot; <span class="font-mono text-xs text-[#64748B]">{{ $booking->pic_phone }}</span>
                        </div>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8]">Jumlah Peserta</div>
                        <div class="font-mono tabular-nums font-bold text-[#0F172A] mt-1">{{ $booking->participant_count }} orang</div>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8]">Tanggal Kunjungan</div>
                        <div class="font-mono tabular-nums font-bold text-[#0F172A] mt-1">{{ $booking->visit_date->format('d/m/Y') }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8]">Sesi</div>
                        <div class="font-medium text-[#0F172A] mt-1">{{ $booking->visitSession?->session_name }}</div>
                    </div>

                    @if ($booking->visit_type === 'studi_banding' && $booking->topic)
                        <div class="sm:col-span-2 pt-4 border-t border-[#E2E8F0]">
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8]">
                                Topik &amp; Rute ({{ $booking->topic->estimated_minutes }} menit)
                            </div>
                            <div class="font-semibold text-[#0F172A] mt-1">{{ $booking->topic->name }}</div>
                        </div>
                    @endif

                    @if ($booking->visit_type === 'tamu_umum')
                        <div class="sm:col-span-2 pt-4 border-t border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8]">Target Orang / Unit</div>
                                <div class="font-medium text-[#0F172A] mt-1">{{ $booking->target_person_or_unit ?? '—' }}</div>
                            </div>
                            <div>
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8]">Keperluan</div>
                                <div class="text-[#475569] mt-1">{{ $booking->purpose_notes ?? '—' }}</div>
                            </div>
                        </div>
                    @endif

                    @if ($booking->proposal_pdf_path)
                        <div class="sm:col-span-2 pt-4 border-t border-[#E2E8F0]">
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8] mb-2">Surat Permohonan (PDF)</div>
                            <a href="{{ asset('storage/' . $booking->proposal_pdf_path) }}" target="_blank"
                               class="inline-flex items-center gap-2 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-xs font-semibold text-[#0F172A] hover:bg-[#F1F5F9] transition-colors">
                                <svg class="w-4 h-4 text-[#059669]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                Buka Dokumen PDF &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Riwayat Status --}}
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-sm">
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#64748B] mb-5">Log Perubahan Status</h2>
                <div class="relative">
                    <div class="absolute left-[9px] top-3 bottom-3 w-px bg-[#E2E8F0]"></div>
                    <div class="space-y-3">
                        @foreach ($booking->statusLogs as $log)
                            @php
                                $logDot = match($log->new_status) {
                                    'approved' => 'bg-[#059669]',
                                    'rejected' => 'bg-[#EF4444]',
                                    default    => 'bg-[#F59E0B]',
                                };
                            @endphp
                            <div class="relative pl-7">
                                <span class="absolute left-0 top-3.5 w-4.5 h-4.5 rounded-full border-2 border-white {{ $logDot }} shadow-sm" style="width:18px;height:18px;"></span>
                                <div class="flex items-start justify-between gap-4 text-xs border border-[#E2E8F0] bg-[#F8FAFC] rounded-xl p-3.5">
                                    <div>
                                        <span class="font-mono font-bold uppercase text-[#0F172A]">
                                            {{ $log->old_status ? $log->old_status . ' -> ' : '' }}{{ $log->new_status }}
                                        </span>
                                        <p class="text-[#475569] mt-1">{{ $log->notes_or_reason ?? '—' }}</p>
                                        <p class="text-[#94A3B8] mt-1">Oleh: {{ $log->changer?->name ?? 'Pemohon (Publik)' }}</p>
                                    </div>
                                    <div class="font-mono text-[#64748B] whitespace-nowrap">
                                        {{ $log->created_at?->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Panel Aksi Verifikasi --}}
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-sm">
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#0F172A] mb-5">Verifikasi Pengajuan</h2>

                {{-- Form Approve --}}
                <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}" class="space-y-3 pb-5 border-b border-[#E2E8F0]">
                    @csrf
                    <div>
                        <label for="notes_or_reason" class="block text-xs font-semibold text-[#475569] mb-1.5">Catatan Persetujuan (Opsional)</label>
                        <input id="notes_or_reason" name="notes_or_reason" type="text"
                               placeholder="Disetujui oleh Admin Humas"
                               class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-xs text-[#0F172A] focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/10 outline-none transition">
                    </div>
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#059669] hover:bg-[#047857] px-4 py-2.5 text-xs font-semibold text-white cursor-pointer transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Setujui Pengajuan (Approve)
                    </button>
                </form>

                {{-- Form Reject --}}
                <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="space-y-3 pt-5">
                    @csrf
                    <div>
                        <label for="rejection_reason" class="block text-xs font-semibold text-[#475569] mb-1.5">
                            Alasan Penolakan <span class="text-red-500">*</span>
                        </label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="3" required
                                  placeholder="Jelaskan alasan penolakan (minimal 5 karakter)..."
                                  class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-xs text-[#0F172A] focus:border-[#EF4444] focus:ring-2 focus:ring-[#EF4444]/10 outline-none transition">{{ old('rejection_reason') }}</textarea>
                    </div>
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl border border-[#FECACA] bg-[#FEF2F2] hover:bg-[#FEE2E2] px-4 py-2.5 text-xs font-semibold text-[#991B1B] cursor-pointer transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Tolak Pengajuan (Reject)
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
