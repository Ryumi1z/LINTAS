@extends('layouts.guest')

@section('title', 'Cek Status Kunjungan')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
        <div class="mb-8">
            <div class="text-xs font-medium uppercase tracking-wider text-[#71717A]">Pelacakan Mandiri</div>
            <h1 class="text-2xl font-semibold tracking-tight text-[#09090B] mt-1">Cek Status Pengajuan Kunjungan</h1>
            <p class="text-sm text-[#52525B] mt-1">Masukkan Kode Booking Anda untuk memantau status persetujuan dan riwayat proses.</p>
        </div>

        {{-- Form Pencarian Kode --}}
        <form method="GET" action="{{ route('public.track') }}" class="flex flex-col sm:flex-row gap-3 mb-8">
            <input type="text" name="code" value="{{ $code }}" required
                   placeholder="Masukkan Kode Booking (misal: LNT-20261128-001)"
                   class="flex-1 rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3.5 py-2.5 text-sm font-mono uppercase text-[#09090B] placeholder:text-[#A1A1AA] focus:border-[#09090B] focus:outline-none">
            <button type="submit"
                    class="rounded-md bg-[#09090B] px-5 py-2.5 text-sm font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors cursor-pointer">
                Lacak Kode
            </button>
        </form>

        @if (session('just_submitted') && $booking)
            <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
                <div class="font-semibold">Pengajuan Kunjungan Berhasil Dikirim</div>
                <p class="text-xs mt-1">
                    Simpan Kode Booking Anda di bawah ini untuk memantau status persetujuan dari Tim Humas SMK Wikrama Bogor.
                </p>
            </div>
        @endif

        @if ($code !== '' && ! $booking)
            <div class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] p-8 text-center">
                <div class="text-sm font-medium text-[#09090B]">Kode Booking tidak ditemukan</div>
                <p class="text-xs text-[#71717A] mt-1">
                    Pastikan kode <span class="font-mono text-[#09090B]">{{ $code }}</span> sudah benar dan sesuai dengan bukti pengajuan Anda.
                </p>
            </div>
        @endif

        @if ($booking)
            <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md overflow-hidden">
                {{-- Header Kode & Status --}}
                <div class="p-6 border-b border-[#E4E4E7] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="text-xs uppercase tracking-wider text-[#71717A]">Kode Booking</div>
                        <div class="flex items-center gap-2.5 mt-1">
                            <span id="booking-code-text" class="text-xl font-semibold font-mono tabular-nums text-[#09090B]">
                                {{ $booking->booking_code }}
                            </span>
                            <button type="button" onclick="copyBookingCode()"
                                    class="rounded border border-[#E4E4E7] bg-[#FAFAFA] px-2 py-0.5 text-[11px] font-medium text-[#09090B] hover:bg-[#E4E4E7] cursor-pointer">
                                Salin Kode
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        @if ($booking->status === 'approved')
                            <a href="{{ route('public.booking.pdf', $booking->booking_code) }}"
                               class="inline-flex items-center rounded-md bg-[#09090B] px-3 py-1.5 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors">
                                Unduh Bukti PDF
                            </a>
                            <span class="inline-flex items-center rounded px-3 py-1 text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                                Disetujui (Approved)
                            </span>
                        @elseif ($booking->status === 'rejected')
                            <span class="inline-flex items-center rounded px-3 py-1 text-xs font-medium bg-red-50 text-red-800 border border-red-200">
                                Ditolak (Rejected)
                            </span>
                        @else
                            <span class="inline-flex items-center rounded px-3 py-1 text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                Menunggu Verifikasi (Pending)
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Alasan Penolakan jika Rejected --}}
                @if ($booking->status === 'rejected' && $booking->rejection_reason)
                    <div class="px-6 py-4 bg-red-50 border-b border-red-200 text-sm text-red-900">
                        <div class="text-xs font-semibold uppercase tracking-wider text-red-700">Alasan Penolakan</div>
                        <p class="mt-1">{{ $booking->rejection_reason }}</p>
                    </div>
                @endif

                {{-- Detail Informasi --}}
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                    <div>
                        <div class="text-xs text-[#71717A]">Jenis Tamu</div>
                        <div class="font-medium text-[#09090B] mt-0.5">
                            {{ $booking->visit_type === 'studi_banding' ? 'Studi Banding' : 'Tamu Umum' }}
                        </div>
                    </div>

                    <div>
                        <div class="text-xs text-[#71717A]">Instansi / Asal</div>
                        <div class="font-medium text-[#09090B] mt-0.5">
                            {{ $booking->institution_name }} ({{ $booking->institution_category }})
                        </div>
                    </div>

                    <div>
                        <div class="text-xs text-[#71717A]">Penanggung Jawab (PIC)</div>
                        <div class="font-medium text-[#09090B] mt-0.5">
                            {{ $booking->pic_name }} &middot; <span class="font-mono text-xs">{{ $booking->pic_phone }}</span>
                        </div>
                    </div>

                    <div>
                        <div class="text-xs text-[#71717A]">Jumlah Peserta</div>
                        <div class="font-mono tabular-nums font-medium text-[#09090B] mt-0.5">
                            {{ $booking->participant_count }} orang
                        </div>
                    </div>

                    <div>
                        <div class="text-xs text-[#71717A]">Tanggal Kunjungan</div>
                        <div class="font-mono tabular-nums font-medium text-[#09090B] mt-0.5">
                            {{ $booking->visit_date->format('d/m/Y') }}
                        </div>
                    </div>

                    <div>
                        <div class="text-xs text-[#71717A]">Sesi Kunjungan</div>
                        <div class="font-medium text-[#09090B] mt-0.5">
                            {{ $booking->visitSession?->session_name }}
                            <span class="font-mono text-xs text-[#71717A]">
                                ({{ substr($booking->visitSession?->start_time ?? '', 0, 5) }} - {{ substr($booking->visitSession?->end_time ?? '', 0, 5) }})
                            </span>
                        </div>
                    </div>

                    @if ($booking->visit_type === 'studi_banding' && $booking->topic)
                        <div class="sm:col-span-2 pt-3 border-t border-[#E4E4E7]">
                            <div class="text-xs text-[#71717A]">Topik &amp; Rekomendasi Rute ({{ $booking->topic->estimated_minutes }} menit)</div>
                            <div class="font-medium text-[#09090B] mt-0.5">{{ $booking->topic->name }}</div>
                            @if ($booking->topic->locations->isNotEmpty())
                                <div class="flex flex-wrap items-center gap-1.5 text-xs mt-2">
                                    @foreach ($booking->topic->locations as $loc)
                                        <span class="inline-flex items-center rounded border border-[#E4E4E7] bg-[#FAFAFA] px-2 py-0.5 text-[#09090B]">
                                            <span class="font-mono text-[#71717A] mr-1">{{ $loc->pivot->step_order }}.</span>
                                            {{ $loc->name }}
                                        </span>
                                        @if (! $loop->last)
                                            <span class="text-[#A1A1AA]">&rarr;</span>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    @if ($booking->visit_type === 'tamu_umum')
                        <div class="sm:col-span-2 pt-3 border-t border-[#E4E4E7] grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <div class="text-xs text-[#71717A]">Orang / Unit Tujuan</div>
                                <div class="font-medium text-[#09090B] mt-0.5">{{ $booking->target_person_or_unit ?? '—' }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-[#71717A]">Keperluan</div>
                                <div class="text-[#09090B] mt-0.5">{{ $booking->purpose_notes ?? '—' }}</div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Timeline Riwayat Status --}}
                <div class="p-6 border-t border-[#E4E4E7] bg-[#FAFAFA]">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-[#52525B] mb-4">Riwayat Status Pengajuan</h2>
                    <div class="space-y-3">
                        @foreach ($booking->statusLogs as $log)
                            <div class="flex items-start justify-between gap-4 text-xs bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-3.5">
                                <div>
                                    <span class="font-mono font-semibold uppercase text-[#09090B]">{{ $log->new_status }}</span>
                                    @if ($log->notes_or_reason)
                                        <p class="text-[#52525B] mt-1">{{ $log->notes_or_reason }}</p>
                                    @endif
                                </div>
                                <div class="font-mono text-[#71717A] whitespace-nowrap">
                                    {{ $log->created_at?->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <script>
                function copyBookingCode() {
                    const code = document.getElementById('booking-code-text').innerText.trim();
                    navigator.clipboard.writeText(code);
                }
            </script>
        @endif
    </div>
@endsection
