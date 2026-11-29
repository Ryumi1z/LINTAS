@extends('layouts.guest')

@section('title', 'Cek Status Kunjungan')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">

        {{-- Page Header --}}
        <div class="mb-8 reveal-up">
            <div class="text-xs font-semibold uppercase tracking-widest text-[#64748B] mb-1">Pelacakan Mandiri</div>
            <h1 class="text-2xl font-bold tracking-tight text-[#0F172A]">Cek Status Pengajuan Kunjungan</h1>
            <p class="text-sm text-[#475569] mt-1.5">Masukkan Kode Booking Anda untuk memantau status persetujuan dan riwayat proses.</p>
        </div>

        {{-- Search Form --}}
        <form method="GET" action="{{ route('public.track') }}"
              class="reveal-up flex flex-col sm:flex-row gap-3 mb-8">
            <input type="text" name="code" value="{{ $code }}" required
                   placeholder="Contoh: LNT-20261128-001"
                   class="flex-1 rounded-xl border border-[#E2E8F0] bg-white px-4 py-3 text-sm font-mono uppercase text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/10 outline-none transition">
            <button type="submit"
                    class="btn-primary bg-[#059669] hover:bg-[#047857] whitespace-nowrap">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Lacak Kode
            </button>
        </form>

        {{-- Just Submitted --}}
        @if (session('just_submitted') && $booking)
            <div class="mb-6 reveal-up rounded-2xl border border-[#A7F3D0] bg-[#ECFDF5] p-5 flex items-start gap-3">
                <svg class="w-5 h-5 text-[#059669] flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <div class="text-sm font-bold text-[#065F46]">Pengajuan Berhasil Dikirim!</div>
                    <p class="text-xs text-[#065F46] mt-1">
                        Simpan Kode Booking di bawah untuk memantau status persetujuan dari Tim Humas SMK Wikrama Bogor.
                    </p>
                </div>
            </div>
        @endif

        {{-- Not Found --}}
        @if ($code !== '' && ! $booking)
            <div class="reveal-up rounded-2xl border border-[#E2E8F0] bg-white p-10 text-center">
                <div class="w-12 h-12 rounded-2xl bg-[#FEF2F2] flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-[#EF4444]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="text-sm font-bold text-[#0F172A]">Kode Booking tidak ditemukan</div>
                <p class="text-xs text-[#64748B] mt-1">
                    Pastikan kode <span class="font-mono text-[#0F172A] bg-[#F1F5F9] px-1 rounded">{{ $code }}</span> sudah benar.
                </p>
            </div>
        @endif

        {{-- Booking Found --}}
        @if ($booking)
            <div class="reveal-up bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-sm">

                {{-- Status Header --}}
                @php
                    $statusConfig = [
                        'approved' => ['bg' => 'bg-[#ECFDF5]', 'border' => 'border-[#A7F3D0]', 'text' => 'text-[#065F46]', 'label' => 'Disetujui', 'dot' => 'bg-[#059669]'],
                        'rejected' => ['bg' => 'bg-[#FEF2F2]', 'border' => 'border-[#FECACA]', 'text' => 'text-[#991B1B]', 'label' => 'Ditolak', 'dot' => 'bg-[#EF4444]'],
                        'pending'  => ['bg' => 'bg-[#FFFBEB]', 'border' => 'border-[#FDE68A]', 'text' => 'text-[#92400E]', 'label' => 'Menunggu Verifikasi', 'dot' => 'bg-[#F59E0B]'],
                    ];
                    $sc = $statusConfig[$booking->status] ?? $statusConfig['pending'];
                @endphp

                <div class="{{ $sc['bg'] }} {{ $sc['border'] }} border-b px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="w-2.5 h-2.5 rounded-full {{ $sc['dot'] }} {{ $booking->status === 'pending' ? 'animate-pulse' : '' }}"></span>
                        <div>
                            <div class="text-[11px] uppercase tracking-widest font-semibold {{ $sc['text'] }} opacity-70">Status Pengajuan</div>
                            <div class="text-sm font-bold {{ $sc['text'] }}">{{ $sc['label'] }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="text-right">
                            <div class="text-[11px] uppercase tracking-widest text-[#64748B] font-semibold">Kode Booking</div>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span id="booking-code-text" class="text-base font-bold font-mono text-[#0F172A]">{{ $booking->booking_code }}</span>
                                <button type="button" onclick="copyBookingCode()"
                                        class="rounded-lg border border-[#E2E8F0] bg-white px-2 py-0.5 text-[11px] font-semibold text-[#475569] hover:bg-[#F1F5F9] cursor-pointer transition-colors">
                                    Salin
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PDF Download (approved) --}}
                @if ($booking->status === 'approved')
                    <div class="px-6 py-3 bg-[#ECFDF5] border-b border-[#A7F3D0] flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2 text-xs text-[#065F46]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Bukti Booking Resmi tersedia untuk diunduh.
                        </div>
                        <a href="{{ route('public.booking.pdf', $booking->booking_code) }}"
                           class="btn-primary !py-1.5 !px-3.5 !text-xs !rounded-lg bg-[#059669] hover:bg-[#047857]">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Unduh Bukti PDF
                        </a>
                    </div>
                @endif

                {{-- Rejection Reason --}}
                @if ($booking->status === 'rejected' && $booking->rejection_reason)
                    <div class="px-6 py-4 bg-[#FEF2F2] border-b border-[#FECACA]">
                        <div class="text-xs font-bold uppercase tracking-wider text-[#991B1B] mb-1">Alasan Penolakan</div>
                        <p class="text-sm text-[#991B1B]">{{ $booking->rejection_reason }}</p>
                    </div>
                @endif

                {{-- Detail Info --}}
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                        @php
                            $fieldCls = 'text-xs font-semibold uppercase tracking-wider text-[#94A3B8] mb-1';
                            $valCls   = 'font-medium text-[#0F172A]';
                        @endphp

                        <div>
                            <div class="{{ $fieldCls }}">Jenis Tamu</div>
                            <div class="{{ $valCls }}">{{ $booking->visit_type === 'studi_banding' ? 'Studi Banding' : 'Tamu Umum' }}</div>
                        </div>
                        <div>
                            <div class="{{ $fieldCls }}">Instansi / Asal</div>
                            <div class="{{ $valCls }}">{{ $booking->institution_name }} <span class="text-[#64748B] font-normal">({{ $booking->institution_category }})</span></div>
                        </div>
                        <div>
                            <div class="{{ $fieldCls }}">Penanggung Jawab (PIC)</div>
                            <div class="{{ $valCls }}">{{ $booking->pic_name }} <span class="font-mono text-xs text-[#64748B]">{{ $booking->pic_phone }}</span></div>
                        </div>
                        <div>
                            <div class="{{ $fieldCls }}">Jumlah Peserta</div>
                            <div class="font-mono font-bold text-[#0F172A]">{{ $booking->participant_count }} orang</div>
                        </div>
                        <div>
                            <div class="{{ $fieldCls }}">Tanggal Kunjungan</div>
                            <div class="font-mono font-bold text-[#0F172A]">{{ $booking->visit_date->format('d/m/Y') }}</div>
                        </div>
                        <div>
                            <div class="{{ $fieldCls }}">Sesi Kunjungan</div>
                            <div class="{{ $valCls }}">
                                {{ $booking->visitSession?->session_name }}
                                <span class="font-mono text-xs text-[#64748B]">
                                    ({{ substr($booking->visitSession?->start_time ?? '', 0, 5) }} - {{ substr($booking->visitSession?->end_time ?? '', 0, 5) }})
                                </span>
                            </div>
                        </div>

                        @if ($booking->visit_type === 'studi_banding' && $booking->topic)
                            <div class="sm:col-span-2 pt-4 border-t border-[#E2E8F0]">
                                <div class="{{ $fieldCls }}">Topik &amp; Rute ({{ $booking->topic->estimated_minutes }} menit)</div>
                                <div class="font-semibold text-[#0F172A] mb-2">{{ $booking->topic->name }}</div>
                                @if ($booking->topic->locations->isNotEmpty())
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @foreach ($booking->topic->locations as $loc)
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
                                @endif
                            </div>
                        @endif

                        @if ($booking->visit_type === 'tamu_umum')
                            <div class="sm:col-span-2 pt-4 border-t border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <div class="{{ $fieldCls }}">Orang / Unit Tujuan</div>
                                    <div class="{{ $valCls }}">{{ $booking->target_person_or_unit ?? '—' }}</div>
                                </div>
                                <div>
                                    <div class="{{ $fieldCls }}">Keperluan</div>
                                    <div class="{{ $valCls }}">{{ $booking->purpose_notes ?? '—' }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Timeline Status Log --}}
                <div class="border-t border-[#E2E8F0] p-6 bg-[#F8FAFC]">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-[#64748B] mb-5">Riwayat Status Pengajuan</h2>
                    <div class="relative">
                        {{-- Vertical line --}}
                        <div class="absolute left-[11px] top-4 bottom-4 w-px bg-[#E2E8F0]"></div>

                        <div class="space-y-4">
                            @foreach ($booking->statusLogs as $log)
                                @php
                                    $dotCls = match($log->new_status) {
                                        'approved' => 'bg-[#059669] border-[#A7F3D0]',
                                        'rejected' => 'bg-[#EF4444] border-[#FECACA]',
                                        default    => 'bg-[#F59E0B] border-[#FDE68A] animate-pulse',
                                    };
                                    $cardBg = match($log->new_status) {
                                        'approved' => 'border-[#A7F3D0] bg-[#ECFDF5]',
                                        'rejected' => 'border-[#FECACA] bg-[#FEF2F2]',
                                        default    => 'border-[#FDE68A] bg-[#FFFBEB]',
                                    };
                                    $statusLabel = match($log->new_status) {
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        default    => 'Pending — Menunggu Verifikasi',
                                    };
                                @endphp
                                <div class="relative pl-7">
                                    <span class="absolute left-0 top-3.5 w-5 h-5 rounded-full border-2 border-white {{ $dotCls }} flex items-center justify-center shadow-sm"></span>
                                    <div class="rounded-xl border {{ $cardBg }} p-3.5">
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-xs font-bold uppercase tracking-wide text-[#0F172A]">{{ $statusLabel }}</span>
                                            <span class="text-[11px] font-mono text-[#64748B] whitespace-nowrap">
                                                {{ $log->created_at?->format('d/m/Y H:i') }}
                                            </span>
                                        </div>
                                        @if ($log->notes_or_reason)
                                            <p class="text-xs text-[#475569] mt-1.5">{{ $log->notes_or_reason }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            <script>
                function copyBookingCode() {
                    const code = document.getElementById('booking-code-text').innerText.trim();
                    navigator.clipboard.writeText(code).then(() => {
                        const btn = event.target.closest('button');
                        const orig = btn.textContent;
                        btn.textContent = 'Tersalin!';
                        btn.classList.add('bg-[#ECFDF5]', 'text-[#059669]', 'border-[#A7F3D0]');
                        setTimeout(() => {
                            btn.textContent = orig;
                            btn.classList.remove('bg-[#ECFDF5]', 'text-[#059669]', 'border-[#A7F3D0]');
                        }, 1500);
                    });
                }
            </script>
        @endif
    </div>
@endsection
