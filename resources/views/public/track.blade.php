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

        @if (session('booking_created') && $booking)
            <div id="booking-code-modal"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4"
                 role="dialog" aria-modal="true" aria-labelledby="booking-code-modal-title">
                <div class="max-w-md w-full rounded-2xl bg-white p-6 shadow-2xl border border-slate-200 text-center space-y-4">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-600">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m0 3h.008v.008H12v-.008zM10.29 3.86 1.82 18.14A2 2 0 003.54 21h16.92a2 2 0 001.72-2.86L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 id="booking-code-modal-title" class="text-lg font-bold leading-snug text-slate-900">
                            Pengajuan Berhasil! Wajib Simpan Kode Booking Anda
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Kode ini adalah satu-satunya kunci untuk melacak status verifikasi dan mengunduh Bukti Booking PDF Anda.
                        </p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-100 py-3 px-4 font-mono text-xl font-bold tracking-wider text-slate-900">
                        {{ $booking->booking_code }}
                    </div>
                    <p id="modal-copy-feedback" class="min-h-[1.25rem] text-xs text-red-600" role="status" aria-live="polite"></p>
                    <div class="space-y-2">
                        <button id="copy-booking-code-modal" type="button"
                                class="w-full rounded-xl bg-[#059669] px-4 py-3 text-sm font-bold text-white transition-colors hover:bg-[#047857]">
                            Salin Kode Booking
                        </button>
                        <button id="continue-to-booking-status" type="button" disabled
                                class="w-full cursor-not-allowed rounded-xl bg-slate-200 px-4 py-3 text-sm font-semibold text-slate-400 transition-colors">
                            Lanjut ke Halaman Status (Salin Kode Dulu)
                        </button>
                    </div>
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
            @if (session('booking_created'))
                <div id="booking-code-reminder"
                     class="mb-4 hidden flex-col gap-3 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 sm:flex-row sm:items-center sm:justify-between"
                     role="status" aria-live="polite">
                    <div class="flex items-start gap-2.5 text-sm text-amber-900">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m0 3h.008v.008H12v-.008zM10.29 3.86 1.82 18.14A2 2 0 003.54 21h16.92a2 2 0 001.72-2.86L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                        <p>
                            Jangan lupa simpan Kode Booking
                            <span class="font-mono font-bold">{{ $booking->booking_code }}</span>
                            sebelum menutup halaman ini.
                        </p>
                    </div>
                    <button id="copy-booking-code-again" type="button"
                            class="shrink-0 rounded-lg border border-amber-300 bg-white px-3 py-2 text-xs font-bold text-amber-900 transition-colors hover:bg-amber-100">
                        Salin Ulang
                    </button>
                    <span id="reminder-copy-feedback" class="sr-only" role="status" aria-live="polite"></span>
                </div>
            @endif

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
                                <button type="button" onclick="copyBookingCode(this)"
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
                async function copyTextToClipboard(text) {
                    if (navigator.clipboard?.writeText) {
                        try {
                            await navigator.clipboard.writeText(text);
                            return;
                        } catch (error) {
                            // Fall back for local HTTP or denied clipboard permissions.
                        }
                    }

                    const textarea = document.createElement('textarea');
                    textarea.value = text;
                    textarea.setAttribute('readonly', '');
                    textarea.style.position = 'fixed';
                    textarea.style.opacity = '0';
                    document.body.appendChild(textarea);
                    textarea.select();

                    const copied = document.execCommand('copy');
                    textarea.remove();

                    if (!copied) {
                        throw new Error('Kode Booking tidak dapat disalin. Silakan salin secara manual.');
                    }
                }

                async function copyBookingCode(button) {
                    const code = document.getElementById('booking-code-text').textContent.trim();
                    const originalText = button.textContent;

                    try {
                        await copyTextToClipboard(code);
                        button.textContent = 'Tersalin ✓';
                        button.classList.add('bg-[#ECFDF5]', 'text-[#059669]', 'border-[#A7F3D0]');
                        window.setTimeout(() => {
                            button.textContent = originalText;
                            button.classList.remove('bg-[#ECFDF5]', 'text-[#059669]', 'border-[#A7F3D0]');
                        }, 2000);
                    } catch (error) {
                        window.alert(error.message);
                    }
                }

                const bookingCodeModal = document.getElementById('booking-code-modal');
                const bookingCodeReminder = document.getElementById('booking-code-reminder');

                if (bookingCodeModal && bookingCodeReminder) {
                    const modalCopyButton = document.getElementById('copy-booking-code-modal');
                    const continueButton = document.getElementById('continue-to-booking-status');
                    const modalCopyFeedback = document.getElementById('modal-copy-feedback');
                    const reminderCopyButton = document.getElementById('copy-booking-code-again');
                    const reminderCopyFeedback = document.getElementById('reminder-copy-feedback');
                    const bookingCode = @json($booking->booking_code);

                    document.body.classList.add('overflow-hidden');
                    modalCopyButton.focus();

                    bookingCodeModal.addEventListener('keydown', function (event) {
                        if (event.key === 'Escape') {
                            event.preventDefault();
                            event.stopPropagation();
                            return;
                        }

                        if (event.key === 'Tab') {
                            const focusableButtons = Array.from(bookingCodeModal.querySelectorAll('button:not([disabled])'));
                            const firstButton = focusableButtons[0];
                            const lastButton = focusableButtons[focusableButtons.length - 1];

                            if (event.shiftKey && document.activeElement === firstButton) {
                                event.preventDefault();
                                lastButton.focus();
                            } else if (!event.shiftKey && document.activeElement === lastButton) {
                                event.preventDefault();
                                firstButton.focus();
                            }
                        }
                    });

                    modalCopyButton.addEventListener('click', async function () {
                        modalCopyFeedback.textContent = '';

                        try {
                            await copyTextToClipboard(bookingCode);
                            modalCopyButton.textContent = 'Kode Berhasil Tersalin ✓';
                            modalCopyButton.classList.remove('bg-[#059669]', 'hover:bg-[#047857]');
                            modalCopyButton.classList.add('bg-emerald-700');
                            continueButton.disabled = false;
                            continueButton.textContent = 'Lanjut ke Halaman Status';
                            continueButton.classList.remove('cursor-not-allowed', 'bg-slate-200', 'text-slate-400');
                            continueButton.classList.add('bg-slate-900', 'text-white', 'hover:bg-slate-800');
                            continueButton.focus();
                        } catch (error) {
                            modalCopyFeedback.textContent = error.message;
                        }
                    });

                    continueButton.addEventListener('click', function () {
                        if (continueButton.disabled) {
                            return;
                        }

                        bookingCodeModal.remove();
                        bookingCodeReminder.classList.remove('hidden');
                        bookingCodeReminder.classList.add('flex');
                        document.body.classList.remove('overflow-hidden');
                        reminderCopyButton.focus();
                    });

                    reminderCopyButton.addEventListener('click', async function () {
                        const originalText = 'Salin Ulang';
                        reminderCopyFeedback.textContent = '';

                        try {
                            await copyTextToClipboard(bookingCode);
                            reminderCopyButton.textContent = 'Tersalin ✓';
                            reminderCopyFeedback.textContent = 'Kode Booking berhasil disalin.';
                            window.setTimeout(() => {
                                reminderCopyButton.textContent = originalText;
                                reminderCopyFeedback.textContent = '';
                            }, 2000);
                        } catch (error) {
                            reminderCopyFeedback.textContent = error.message;
                        }
                    });
                }
            </script>
        @endif
    </div>
@endsection
