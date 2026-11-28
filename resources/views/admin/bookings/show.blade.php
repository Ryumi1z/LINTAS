@extends('layouts.app')

@section('title', 'Detail Pengajuan ' . $booking->booking_code)
@section('breadcrumb', 'Operasional / Antrean Pengajuan / ' . $booking->booking_code)
@section('page_title', 'Detail Pengajuan: ' . $booking->booking_code)

@section('header_actions')
    <div class="flex items-center gap-2">
        @if ($booking->status === 'approved')
            <a href="{{ route('public.booking.pdf', $booking->booking_code) }}"
               class="rounded-md bg-[#09090B] px-3 py-1.5 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A]">
                Cetak Bukti PDF
            </a>
        @endif
        <a href="{{ route('admin.bookings.index') }}"
           class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA]">
            &larr; Kembali ke Antrean
        </a>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Detail Utama --}}
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-6">
                <div class="flex items-center justify-between pb-4 border-b border-[#E4E4E7]">
                    <div>
                        <div class="text-xs text-[#71717A]">Kode Booking</div>
                        <div class="text-lg font-mono font-semibold text-[#09090B]">{{ $booking->booking_code }}</div>
                    </div>
                    <div>
                        @if ($booking->status === 'approved')
                            <span class="inline-flex items-center rounded px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Approved</span>
                        @elseif ($booking->status === 'rejected')
                            <span class="inline-flex items-center rounded px-2.5 py-1 text-xs font-medium bg-red-50 text-red-700 border border-red-200">Rejected</span>
                        @else
                            <span class="inline-flex items-center rounded px-2.5 py-1 text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">Pending</span>
                        @endif
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <div class="text-xs text-[#71717A]">Jenis Kunjungan</div>
                        <div class="font-medium mt-0.5">{{ $booking->visit_type === 'studi_banding' ? 'Studi Banding' : 'Tamu Umum' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#71717A]">Instansi / Asal</div>
                        <div class="font-medium mt-0.5">{{ $booking->institution_name }} ({{ $booking->institution_category }})</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#71717A]">Penanggung Jawab (PIC)</div>
                        <div class="font-medium mt-0.5">{{ $booking->pic_name }} &middot; <span class="font-mono text-xs">{{ $booking->pic_phone }}</span></div>
                    </div>
                    <div>
                        <div class="text-xs text-[#71717A]">Jumlah Peserta</div>
                        <div class="font-mono tabular-nums font-medium mt-0.5">{{ $booking->participant_count }} orang</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#71717A]">Tanggal Kunjungan</div>
                        <div class="font-mono tabular-nums font-medium mt-0.5">{{ $booking->visit_date->format('d/m/Y') }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#71717A]">Sesi</div>
                        <div class="font-medium mt-0.5">{{ $booking->visitSession?->session_name }}</div>
                    </div>

                    @if ($booking->visit_type === 'studi_banding' && $booking->topic)
                        <div class="sm:col-span-2 pt-3 border-t border-[#E4E4E7]">
                            <div class="text-xs text-[#71717A]">Topik &amp; Rute ({{ $booking->topic->estimated_minutes }} menit)</div>
                            <div class="font-medium mt-0.5">{{ $booking->topic->name }}</div>
                        </div>
                    @endif

                    @if ($booking->visit_type === 'tamu_umum')
                        <div class="sm:col-span-2 pt-3 border-t border-[#E4E4E7] grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <div class="text-xs text-[#71717A]">Target Orang / Unit</div>
                                <div class="font-medium mt-0.5">{{ $booking->target_person_or_unit ?? '—' }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-[#71717A]">Keperluan</div>
                                <div class="mt-0.5">{{ $booking->purpose_notes ?? '—' }}</div>
                            </div>
                        </div>
                    @endif

                    @if ($booking->proposal_pdf_path)
                        <div class="sm:col-span-2 pt-3 border-t border-[#E4E4E7]">
                            <div class="text-xs text-[#71717A] mb-1">Surat Permohonan (PDF)</div>
                            <a href="{{ asset('storage/' . $booking->proposal_pdf_path) }}" target="_blank"
                               class="inline-flex items-center rounded-md border border-[#E4E4E7] bg-[#FAFAFA] px-3 py-1.5 text-xs font-medium text-[#09090B] hover:bg-[#E4E4E7]">
                                Buka Dokumen PDF &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Riwayat Status --}}
            <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-6">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[#52525B] mb-4">Log Perubahan Status</h2>
                <div class="space-y-3">
                    @foreach ($booking->statusLogs as $log)
                        <div class="flex items-start justify-between gap-4 text-xs border border-[#E4E4E7] bg-[#FAFAFA] rounded-md p-3.5">
                            <div>
                                <span class="font-mono font-semibold uppercase text-[#09090B]">
                                    {{ $log->old_status ? $log->old_status . ' -> ' : '' }}{{ $log->new_status }}
                                </span>
                                <p class="text-[#52525B] mt-1">{{ $log->notes_or_reason ?? '—' }}</p>
                                <p class="text-[#71717A] mt-1">Oleh: {{ $log->changer?->name ?? 'Pemohon (Publik)' }}</p>
                            </div>
                            <div class="font-mono text-[#71717A] whitespace-nowrap">
                                {{ $log->created_at?->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Panel Aksi Verifikasi --}}
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-6">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[#09090B] mb-4">Verifikasi Pengajuan</h2>

                {{-- Form Approve --}}
                <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}" class="space-y-3 pb-5 border-b border-[#E4E4E7]">
                    @csrf
                    <div>
                        <label for="notes_or_reason" class="block text-xs text-[#71717A] mb-1">Catatan Persetujuan (Opsional)</label>
                        <input id="notes_or_reason" name="notes_or_reason" type="text"
                               placeholder="Disetujui oleh Admin Humas"
                               class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#09090B] focus:border-[#09090B] focus:outline-none">
                    </div>
                    <button type="submit"
                            class="w-full rounded-md bg-[#09090B] px-4 py-2 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] cursor-pointer">
                        Setujui Pengajuan (Approve)
                    </button>
                </form>

                {{-- Form Reject --}}
                <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="space-y-3 pt-5">
                    @csrf
                    <div>
                        <label for="rejection_reason" class="block text-xs text-[#71717A] mb-1">
                            Alasan Penolakan <span class="text-red-600">*</span>
                        </label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="3" required
                                  placeholder="Jelaskan alasan penolakan (minimal 5 karakter)..."
                                  class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#09090B] focus:border-[#09090B] focus:outline-none">{{ old('rejection_reason') }}</textarea>
                    </div>
                    <button type="submit"
                            class="w-full rounded-md border border-red-200 bg-[#FFFFFF] px-4 py-2 text-xs font-medium text-red-700 hover:bg-red-50 cursor-pointer">
                        Tolak Pengajuan (Reject)
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
