@extends('layouts.guest')

@section('title', 'Ajukan Kunjungan')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
        <div class="mb-8">
            <div class="text-xs font-medium uppercase tracking-wider text-[#71717A]">Formulir Pengajuan</div>
            <h1 class="text-2xl font-semibold tracking-tight text-[#09090B] mt-1">Ajukan Kunjungan ke SMK Wikrama Bogor</h1>
            <p class="text-sm text-[#52525B] mt-1">Pilih jenis kunjungan di bawah ini. Tidak diperlukan akun untuk mengajukan permohonan.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <div class="font-medium mb-1">Pengajuan belum dapat diproses:</div>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('public.booking.store') }}" enctype="multipart/form-data"
              class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-6 sm:p-8 space-y-6">
            @csrf

            {{-- Pilihan Mode Kunjungan --}}
            <div>
                <label class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-2.5">
                    Jenis Kunjungan <span class="text-red-600">*</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="visit_type" value="studi_banding" class="peer sr-only"
                               {{ old('visit_type', 'studi_banding') === 'studi_banding' ? 'checked' : '' }}>
                        <div class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] p-4 peer-checked:border-[#09090B] peer-checked:bg-[#FAFAFA] transition-colors">
                            <div class="text-sm font-semibold text-[#09090B]">Studi Banding</div>
                            <div class="text-xs text-[#71717A] mt-1">Instansi / Sekolah / Industri. Wajib H-7, pilih topik, &amp; surat PDF.</div>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="visit_type" value="tamu_umum" class="peer sr-only"
                               {{ old('visit_type') === 'tamu_umum' ? 'checked' : '' }}>
                        <div class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] p-4 peer-checked:border-[#09090B] peer-checked:bg-[#FAFAFA] transition-colors">
                            <div class="text-sm font-semibold text-[#09090B]">Tamu Umum</div>
                            <div class="text-xs text-[#71717A] mt-1">Orang Tua Wali / Alumni / Pihak Luar. Tanpa syarat H-7 &amp; PDF opsional.</div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Identitas Tamu / Instansi --}}
            <div class="pt-4 border-t border-[#E4E4E7] grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="institution_name" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Nama Instansi / Asal Tamu <span class="text-red-600">*</span>
                    </label>
                    <input id="institution_name" name="institution_name" type="text" value="{{ old('institution_name') }}" required
                           placeholder="Contoh: SMKN 1 Jakarta / Orang Tua Siswa"
                           class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
                </div>

                <div>
                    <label for="institution_category" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Kategori Tamu <span class="text-red-600">*</span>
                    </label>
                    <input id="institution_category" name="institution_category" type="text" value="{{ old('institution_category') }}" required
                           placeholder="Contoh: Sekolah / Industri / Orang Tua / Alumni"
                           class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
                </div>

                <div>
                    <label for="pic_name" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Nama Penanggung Jawab (PIC) <span class="text-red-600">*</span>
                    </label>
                    <input id="pic_name" name="pic_name" type="text" value="{{ old('pic_name') }}" required
                           class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
                </div>

                <div>
                    <label for="pic_phone" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        No. WhatsApp / Telepon PIC <span class="text-red-600">*</span>
                    </label>
                    <input id="pic_phone" name="pic_phone" type="text" value="{{ old('pic_phone') }}" required
                           placeholder="08xxxxxxxxxx"
                           class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm font-mono text-[#09090B] focus:border-[#09090B] focus:outline-none">
                </div>

                <div>
                    <label for="participant_count" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Jumlah Peserta / Orang <span class="text-red-600">*</span>
                    </label>
                    <input id="participant_count" name="participant_count" type="number" min="1" value="{{ old('participant_count', 1) }}" required
                           class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm font-mono text-[#09090B] focus:border-[#09090B] focus:outline-none">
                </div>
            </div>

            {{-- Bagian Khusus Studi Banding --}}
            <div id="section-studi-banding" class="pt-4 border-t border-[#E4E4E7] space-y-4">
                <div>
                    <label for="topic_id" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Topik Studi Banding <span class="text-red-600">*</span>
                    </label>
                    <select id="topic_id" name="topic_id"
                            class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
                        <option value="">— Pilih Topik Kunjungan —</option>
                        @foreach ($topics as $topic)
                            <option value="{{ $topic->id }}" {{ old('topic_id') == $topic->id ? 'selected' : '' }}>
                                {{ $topic->name }} ({{ $topic->estimated_minutes }} menit)
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Preview Rute Otomatis --}}
                <div id="route-preview-box" class="hidden rounded-md border border-[#E4E4E7] bg-[#FAFAFA] p-4">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="font-medium uppercase tracking-wider text-[#52525B]">Rekomendasi Rute Lokasi</span>
                        <span id="route-duration" class="font-mono text-[#09090B]"></span>
                    </div>
                    <div id="route-steps" class="flex flex-wrap items-center gap-1.5 text-xs"></div>
                </div>
            </div>

            {{-- Bagian Khusus Tamu Umum --}}
            <div id="section-tamu-umum" class="hidden pt-4 border-t border-[#E4E4E7] space-y-4">
                <div>
                    <label for="target_person_or_unit" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Orang / Unit yang Ingin Ditemui (Opsional)
                    </label>
                    <input id="target_person_or_unit" name="target_person_or_unit" type="text" value="{{ old('target_person_or_unit') }}"
                           placeholder="Contoh: Wali Kelas XI PPLG / Tata Usaha / Kepala Sekolah"
                           class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
                </div>

                <div>
                    <label for="purpose_notes" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Keperluan / Catatan Kedatangan (Opsional)
                    </label>
                    <textarea id="purpose_notes" name="purpose_notes" rows="2"
                              placeholder="Jelaskan keperluan singkat kunjungan Anda..."
                              class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">{{ old('purpose_notes') }}</textarea>
                </div>
            </div>

            {{-- Jadwal & Dokumen --}}
            <div class="pt-4 border-t border-[#E4E4E7] grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="visit_date" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Tanggal Kunjungan <span class="text-red-600">*</span>
                    </label>
                    <input id="visit_date" name="visit_date" type="date" value="{{ old('visit_date') }}" required
                           class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm font-mono text-[#09090B] focus:border-[#09090B] focus:outline-none">
                    <p id="date-hint" class="text-[11px] text-[#71717A] mt-1">Minimal H-7 dari hari ini ({{ $minStudiBandingDate }}).</p>
                </div>

                <div>
                    <label for="visit_session_id" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Sesi Kunjungan <span class="text-red-600">*</span>
                    </label>
                    <select id="visit_session_id" name="visit_session_id" required
                            class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
                        <option value="">— Pilih Sesi —</option>
                        @foreach ($sessions as $session)
                            <option value="{{ $session->id }}" {{ old('visit_session_id') == $session->id ? 'selected' : '' }}>
                                {{ $session->session_name }} ({{ substr($session->start_time, 0, 5) }} - {{ substr($session->end_time, 0, 5) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="proposal_pdf" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                    Surat Permohonan (PDF, Maks 2MB) <span id="pdf-required-mark" class="text-red-600">*</span>
                </label>
                <input id="proposal_pdf" name="proposal_pdf" type="file" accept="application/pdf"
                       class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#52525B] file:mr-3 file:rounded file:border-0 file:bg-[#09090B] file:px-3 file:py-1 file:text-xs file:font-medium file:text-[#FFFFFF]">
            </div>

            <div class="pt-4 border-t border-[#E4E4E7]">
                <button type="submit"
                        class="w-full sm:w-auto rounded-md bg-[#09090B] px-6 py-2.5 text-sm font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors cursor-pointer">
                    Kirim Pengajuan Kunjungan
                </button>
            </div>
        </form>
    </div>

    @php
        $topicsJson = $topics->mapWithKeys(function ($t) {
            return [
                $t->id => [
                    'minutes' => $t->estimated_minutes,
                    'routes' => $t->locations->map(fn ($l) => [
                        'step' => $l->pivot->step_order,
                        'name' => $l->name,
                    ])->values(),
                ],
            ];
        });
    @endphp

    <script>
        (function () {
            const topicsData = @json($topicsJson);
            const minStudiBanding = @json($minStudiBandingDate);
            const todayDate = @json($todayDate);

            const radios = document.querySelectorAll('input[name="visit_type"]');
            const secStudi = document.getElementById('section-studi-banding');
            const secTamu = document.getElementById('section-tamu-umum');
            const visitDateInput = document.getElementById('visit_date');
            const dateHint = document.getElementById('date-hint');
            const pdfMark = document.getElementById('pdf-required-mark');
            const topicSelect = document.getElementById('topic_id');
            const routeBox = document.getElementById('route-preview-box');
            const routeDuration = document.getElementById('route-duration');
            const routeSteps = document.getElementById('route-steps');

            function syncMode() {
                const selected = document.querySelector('input[name="visit_type"]:checked')?.value || 'studi_banding';
                if (selected === 'studi_banding') {
                    secStudi.classList.remove('hidden');
                    secTamu.classList.add('hidden');
                    visitDateInput.min = minStudiBanding;
                    dateHint.textContent = `Minimal H-7 dari hari ini (${minStudiBanding}).`;
                    pdfMark.classList.remove('hidden');
                } else {
                    secStudi.classList.add('hidden');
                    secTamu.classList.remove('hidden');
                    visitDateInput.min = todayDate;
                    dateHint.textContent = `Minimal hari ini (${todayDate}).`;
                    pdfMark.classList.add('hidden');
                }
            }

            function syncRoutePreview() {
                const topicId = topicSelect.value;
                const data = topicsData[topicId];
                if (!data || !data.routes.length) {
                    routeBox.classList.add('hidden');
                    return;
                }
                routeDuration.textContent = `Estimasi ${data.minutes} menit`;
                routeSteps.innerHTML = data.routes.map((r, i) => {
                    const arrow = i < data.routes.length - 1 ? '<span class="text-[#A1A1AA]">&rarr;</span>' : '';
                    return `<span class="inline-flex items-center rounded border border-[#E4E4E7] bg-[#FFFFFF] px-2 py-0.5 text-[#09090B]"><span class="font-mono text-[#71717A] mr-1">${r.step}.</span>${r.name}</span>${arrow}`;
                }).join('');
                routeBox.classList.remove('hidden');
            }

            radios.forEach(r => r.addEventListener('change', syncMode));
            topicSelect.addEventListener('change', syncRoutePreview);

            syncMode();
            syncRoutePreview();
        })();
    </script>
@endsection
