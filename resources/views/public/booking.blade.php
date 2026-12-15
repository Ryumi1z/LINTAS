@extends('layouts.guest')

@section('title', 'Ajukan Kunjungan')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .flatpickr-calendar.inline {
            width: 100%;
            max-width: 100%;
            border: 1px solid #E2E8F0;
            border-radius: 0.75rem;
            box-shadow: none;
            overflow: hidden;
            box-sizing: border-box;
        }

        .flatpickr-calendar.inline .flatpickr-rContainer,
        .flatpickr-calendar.inline .flatpickr-days,
        .flatpickr-calendar.inline .dayContainer {
            width: 100% !important;
            max-width: 100% !important;
        }

        .flatpickr-calendar.inline .flatpickr-weekdaycontainer,
        .flatpickr-calendar.inline .dayContainer {
            display: grid !important;
            grid-template-columns: repeat(7, 1fr) !important;
            place-items: center !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        .flatpickr-calendar.inline .flatpickr-weekday {
            width: 100%;
        }

        .flatpickr-calendar.inline .flatpickr-day {
            width: 36px;
            height: 36px;
            max-width: 36px;
            line-height: 36px;
            justify-self: center;
        }

        .flatpickr-calendar.inline .flatpickr-months {
            position: relative;
            justify-content: center;
            align-items: center;
        }

        .flatpickr-calendar.inline .flatpickr-month {
            position: relative;
        }

        .flatpickr-calendar.inline .flatpickr-current-month {
            left: 12.5%;
            width: 75%;
            text-align: center;
        }

        .flatpickr-calendar.inline .flatpickr-prev-month {
            left: 0;
        }

        .flatpickr-calendar.inline .flatpickr-next-month {
            right: 0;
        }

        .flatpickr-calendar.inline .flatpickr-day.today {
            border-color: #059669;
        }

        .flatpickr-calendar.inline .flatpickr-day.selected,
        .flatpickr-calendar.inline .flatpickr-day.selected:hover {
            background: #059669;
            border-color: #059669;
        }

        .flatpickr-calendar.inline .flatpickr-day.lintas-blocked-day {
            background: #FEE2E2;
            color: #B91C1C;
            border-color: #FECACA;
            cursor: not-allowed;
        }

        .flatpickr-calendar.inline .flatpickr-day.lintas-full-booked-day {
            background: #E2E8F0;
            color: #94A3B8;
            border-color: #CBD5E1;
            cursor: not-allowed;
        }

        .flatpickr-calendar.inline .flatpickr-day.lintas-booked-day {
            background: #FEF3C7;
            color: #92400E;
            border-color: #FDE68A;
        }

        .flatpickr-calendar.inline .flatpickr-day.selected.lintas-booked-day {
            background: #059669;
            color: #FFFFFF;
            border-color: #059669;
        }
    </style>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">

        {{-- Page Header --}}
        <div class="mb-8 reveal-up">
            <div class="text-xs font-semibold uppercase tracking-widest text-[#64748B] mb-1">Formulir Pengajuan</div>
            <h1 class="text-2xl font-bold tracking-tight text-[#0F172A]">Ajukan Kunjungan ke SMK Wikrama Bogor</h1>
            <p class="text-sm text-[#475569] mt-1.5">Pilih jenis kunjungan di bawah. Tidak diperlukan akun untuk mengajukan permohonan.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                <div class="flex items-center gap-2 font-semibold mb-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/>
                    </svg>
                    Pengajuan belum dapat diproses:
                </div>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('public.booking.store') }}" enctype="multipart/form-data"
              class="bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 space-y-7 shadow-sm">
            @csrf

            {{-- ── Pilihan Jenis Kunjungan ── --}}
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#475569] mb-3">
                    Jenis Kunjungan <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    {{-- Studi Banding --}}
                    <label class="cursor-pointer group">
                        <input type="radio" name="visit_type" value="studi_banding" class="peer sr-only"
                               {{ old('visit_type', 'studi_banding') === 'studi_banding' ? 'checked' : '' }}>
                        <div class="rounded-2xl border-2 border-[#E2E8F0] bg-[#F8FAFC] p-4
                                    peer-checked:border-[#059669] peer-checked:bg-[#ECFDF5]
                                    group-hover:border-[#CBD5E1] transition-all duration-150">
                            <div class="flex items-center gap-2.5 mb-2">
                                <div class="w-8 h-8 rounded-xl bg-[#059669]/10 flex items-center justify-center peer-checked:bg-[#059669]/20 transition-colors">
                                    <svg class="w-4 h-4 text-[#059669]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <div class="text-sm font-bold text-[#0F172A]">Studi Banding</div>
                            </div>
                            <div class="text-xs text-[#475569] leading-relaxed">Instansi / Sekolah / Industri. Wajib H-3, pilih topik, &amp; unggah surat PDF.</div>
                        </div>
                    </label>

                    {{-- Tamu Umum --}}
                    <label class="cursor-pointer group">
                        <input type="radio" name="visit_type" value="tamu_umum" class="peer sr-only"
                               {{ old('visit_type') === 'tamu_umum' ? 'checked' : '' }}>
                        <div class="rounded-2xl border-2 border-[#E2E8F0] bg-[#F8FAFC] p-4
                                    peer-checked:border-[#3B82F6] peer-checked:bg-[#EFF6FF]
                                    group-hover:border-[#CBD5E1] transition-all duration-150">
                            <div class="flex items-center gap-2.5 mb-2">
                                <div class="w-8 h-8 rounded-xl bg-[#3B82F6]/10 flex items-center justify-center transition-colors">
                                    <svg class="w-4 h-4 text-[#3B82F6]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <div class="text-sm font-bold text-[#0F172A]">Tamu Umum</div>
                            </div>
                            <div class="text-xs text-[#475569] leading-relaxed">Orang Tua Wali / Alumni / Pihak Luar. Tanpa syarat H-3, PDF opsional.</div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- ── Identitas Tamu / Instansi ── --}}
            <div class="pt-5 border-t border-[#E2E8F0]">
                <div class="text-xs font-semibold uppercase tracking-wider text-[#475569] mb-4">Identitas Pemohon</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @php
                        $inputCls = "w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/10 outline-none transition";
                        $labelCls = "block text-xs font-semibold uppercase tracking-wider text-[#475569] mb-1.5";
                    @endphp

                    <div>
                        <label for="institution_name" class="{{ $labelCls }}">Nama Instansi / Asal Tamu <span class="text-red-500">*</span></label>
                        <input id="institution_name" name="institution_name" type="text"
                               value="{{ old('institution_name') }}" required
                               placeholder="Contoh: SMKN 1 Jakarta / Orang Tua Siswa"
                               class="{{ $inputCls }}">
                    </div>
                    <div>
                        <label for="institution_category" class="{{ $labelCls }}">Kategori Tamu <span class="text-red-500">*</span></label>
                        <select id="institution_category" name="institution_category" required
                                class="{{ $inputCls }} @error('institution_category') border-red-400 focus:border-red-500 focus:ring-red-500/10 @enderror">
                            <option value="">— Pilih Kategori Tamu —</option>
                        </select>
                        @error('institution_category')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="pic_name" class="{{ $labelCls }}">Nama PIC / Penanggung Jawab <span class="text-red-500">*</span></label>
                        <input id="pic_name" name="pic_name" type="text"
                               value="{{ old('pic_name') }}" required
                               class="{{ $inputCls }}">
                    </div>
                    <div>
                        <label for="pic_phone" class="{{ $labelCls }}">No. WhatsApp / Telepon PIC <span class="text-red-500">*</span></label>
                        <input id="pic_phone" name="pic_phone" type="text"
                               value="{{ old('pic_phone') }}" required
                               placeholder="08xxxxxxxxxx"
                               class="{{ $inputCls }} font-mono">
                    </div>
                    <div>
                        <label for="participant_count" class="{{ $labelCls }}">Jumlah Peserta / Orang <span class="text-red-500">*</span></label>
                        <input id="participant_count" name="participant_count" type="number" min="1"
                               value="{{ old('participant_count', 1) }}" required
                               class="{{ $inputCls }} font-mono">
                    </div>
                </div>
            </div>

            {{-- ── Bagian Khusus Studi Banding ── --}}
            <div id="section-studi-banding" class="pt-5 border-t border-[#E2E8F0] space-y-4">
                <div class="text-xs font-semibold uppercase tracking-wider text-[#475569] mb-3">Topik Studi Banding</div>
                <div>
                    <label for="topic_id" class="{{ $labelCls }}">Topik Kunjungan <span class="text-red-500">*</span></label>
                    <select id="topic_id" name="topic_id" class="{{ $inputCls }}">
                        <option value="">— Pilih Topik Kunjungan —</option>
                        @foreach ($topics as $topic)
                            <option value="{{ $topic->id }}" {{ old('topic_id') == $topic->id ? 'selected' : '' }}>
                                {{ $topic->name }} ({{ $topic->estimated_minutes }} menit)
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Route Preview --}}
                <div id="route-preview-box" class="hidden rounded-2xl border border-[#A7F3D0] bg-[#ECFDF5] p-4">
                    <div class="flex items-center justify-between text-xs mb-3">
                        <span class="font-semibold text-[#065F46] uppercase tracking-wider">Rekomendasi Rute Lokasi</span>
                        <span id="route-duration" class="font-mono font-semibold text-[#059669] bg-white border border-[#A7F3D0] px-2 py-0.5 rounded-full text-[11px]"></span>
                    </div>
                    <div id="route-steps" class="flex flex-wrap items-center gap-1.5 text-xs"></div>
                </div>
            </div>

            {{-- ── Bagian Khusus Tamu Umum ── --}}
            <div id="section-tamu-umum" class="hidden pt-5 border-t border-[#E2E8F0] space-y-4">
                <div class="text-xs font-semibold uppercase tracking-wider text-[#475569] mb-3">Keperluan Kunjungan</div>
                <div>
                    <label for="target_person_or_unit" class="{{ $labelCls }}">Orang / Unit yang Ingin Ditemui (Opsional)</label>
                    <input id="target_person_or_unit" name="target_person_or_unit" type="text"
                           value="{{ old('target_person_or_unit') }}"
                           placeholder="Contoh: Wali Kelas XI PPLG / Tata Usaha / Kepala Sekolah"
                           class="{{ $inputCls }}">
                </div>
                <div>
                    <label for="purpose_notes" class="{{ $labelCls }}">Keperluan / Catatan (Opsional)</label>
                    <textarea id="purpose_notes" name="purpose_notes" rows="3"
                              placeholder="Jelaskan keperluan singkat kunjungan Anda..."
                              class="{{ $inputCls }}">{{ old('purpose_notes') }}</textarea>
                </div>
            </div>

            {{-- ── Jadwal & Dokumen ── --}}
            <div class="pt-5 border-t border-[#E2E8F0]">
                <div class="text-xs font-semibold uppercase tracking-wider text-[#475569] mb-4">Jadwal &amp; Dokumen</div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    <div class="space-y-2">
                        <label for="visit_date" class="{{ $labelCls }}">Tanggal Kunjungan <span class="text-red-500">*</span></label>
                        <div id="visit-date-calendar" class="rounded-xl border border-slate-200 bg-white p-4"></div>
                        <input type="hidden" name="visit_date" id="visit_date" value="{{ old('visit_date') }}" required>
                    </div>
                    <div class="space-y-4">
                        <div id="selected-date-card" class="rounded-xl border border-emerald-200 bg-emerald-50/70 px-4 py-3 text-sm text-emerald-900" aria-live="polite">
                            <span class="font-semibold">Tanggal Terpilih:</span>
                            <span id="selected-date-label">Silakan pilih tanggal pada kalender</span>
                        </div>

                        <div>
                            <label for="visit_session_id" class="{{ $labelCls }}">Sesi Kunjungan <span class="text-red-500">*</span></label>
                            <select id="visit_session_id" name="visit_session_id" required class="{{ $inputCls }} w-full">
                                <option value="">— Pilih Sesi —</option>
                                @foreach ($sessions as $session)
                                    @php
                                        $sessionLabel = $session->session_name . ' (' . substr($session->start_time, 0, 5) . ' - ' . substr($session->end_time, 0, 5) . ')';
                                    @endphp
                                    <option value="{{ $session->id }}"
                                            data-max-quota="{{ $session->max_quota }}"
                                            data-base-label="{{ $sessionLabel }}"
                                            {{ old('visit_session_id') == $session->id ? 'selected' : '' }}>
                                        {{ $sessionLabel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 space-y-2.5 text-xs text-slate-600">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 shrink-0 rounded-full border border-emerald-600 bg-emerald-500"></span>
                                Tanggal dipilih
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 shrink-0 rounded-full border border-amber-300 bg-amber-100"></span>
                                Sebagian sesi terjadwal (masih tersedia)
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 shrink-0 rounded-full border border-red-300 bg-red-100"></span>
                                Tanggal diblokir (tidak tersedia)
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 shrink-0 rounded-full border border-slate-300 bg-slate-200"></span>
                                Kuota penuh atau di luar batas waktu pengajuan
                            </div>
                            <p id="date-hint" class="border-t border-slate-200 pt-2.5 text-slate-600">
                                Minimal H-3 dari hari ini ({{ $minStudiBandingDate }}).
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 w-full">
                    <label for="proposal_pdf" class="{{ $labelCls }}">
                        Surat Permohonan PDF (Maks 2MB)
                        <span id="pdf-required-mark" class="text-red-500">*</span>
                    </label>
                    <div class="rounded-2xl border-2 border-dashed border-[#E2E8F0] bg-[#F8FAFC] px-4 py-4 hover:border-[#CBD5E1] transition-colors">
                        <input id="proposal_pdf" name="proposal_pdf" type="file" accept="application/pdf"
                               class="w-full text-xs text-[#64748B]
                                      file:mr-3 file:rounded-xl file:border-0
                                      file:bg-[#0F172A] file:px-3.5 file:py-2
                                      file:text-xs file:font-semibold file:text-white
                                      file:cursor-pointer hover:file:bg-[#1E293B]">
                    </div>
                </div>
            </div>

            {{-- ── Submit ── --}}
            <div class="pt-5 border-t border-[#E2E8F0] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <p class="text-xs text-[#94A3B8]">
                    Dengan mengirim, Anda menyetujui ketentuan kunjungan SMK Wikrama Bogor.
                </p>
                <button type="submit"
                        class="btn-primary bg-[#059669] hover:bg-[#047857] whitespace-nowrap">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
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

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        (function () {
            const topicsData     = @json($topicsJson);
            const categoriesByType = @json($institutionCategories);
            const initialCategory = @json(old('institution_category', ''));
            const minStudiBanding = @json($minStudiBandingDate);
            const todayDate      = @json($todayDate);
            const blockedDates   = @json($blockedDates);
            const partialBookedDates = @json($partialBookedDates);
            const fullBookedDates = @json($fullBookedDates);
            const bookedCountsByDateSession = @json($bookedCountsByDateSession);

            const radios        = document.querySelectorAll('input[name="visit_type"]');
            const secStudi      = document.getElementById('section-studi-banding');
            const secTamu       = document.getElementById('section-tamu-umum');
            const categorySelect= document.getElementById('institution_category');
            const visitDateInput= document.getElementById('visit_date');
            const dateHint      = document.getElementById('date-hint');
            const selectedDateLabel = document.getElementById('selected-date-label');
            const calendarContainer = document.getElementById('visit-date-calendar');
            const visitSessionSelect = document.getElementById('visit_session_id');
            const sessionOptions = Array.from(visitSessionSelect.options)
                .filter(option => option.value !== '');
            const pdfMark       = document.getElementById('pdf-required-mark');
            const topicSelect   = document.getElementById('topic_id');
            const routeBox      = document.getElementById('route-preview-box');
            const routeDuration = document.getElementById('route-duration');
            const routeSteps    = document.getElementById('route-steps');

            function updateSelectedDate(selectedDate) {
                if (!selectedDate) {
                    selectedDateLabel.textContent = 'Silakan pilih tanggal pada kalender';
                    return;
                }

                selectedDateLabel.textContent = new Intl.DateTimeFormat('id-ID', {
                    weekday: 'long',
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric',
                }).format(selectedDate);
            }

            function updateSessionAvailability(selectedDate) {
                const bookedCounts = selectedDate
                    ? (bookedCountsByDateSession[selectedDate] || {})
                    : {};

                sessionOptions.forEach(option => {
                    const maxQuota = Number(option.dataset.maxQuota);
                    const bookedCount = Number(bookedCounts[option.value] || 0);
                    const baseLabel = option.dataset.baseLabel;

                    if (bookedCount >= maxQuota) {
                        option.disabled = true;
                        option.textContent = `${baseLabel} — Kuota Penuh`;

                        if (option.selected) {
                            visitSessionSelect.value = '';
                        }

                        return;
                    }

                    option.disabled = false;
                    option.textContent = selectedDate
                        ? `${baseLabel} — Tersedia (sisa ${maxQuota - bookedCount})`
                        : baseLabel;
                });
            }

            const selectedVisitType = document.querySelector('input[name="visit_type"]:checked')?.value || 'studi_banding';
            const flatpickrInstance = flatpickr(visitDateInput, {
                dateFormat: 'Y-m-d',
                defaultDate: visitDateInput.value || null,
                inline: true,
                appendTo: calendarContainer,
                minDate: selectedVisitType === 'studi_banding' ? minStudiBanding : todayDate,
                disable: Array.from(new Set([...blockedDates, ...fullBookedDates])),
                onDayCreate: function (_dateObject, _dateString, instance, dayElement) {
                    const date = instance.formatDate(dayElement.dateObj, 'Y-m-d');

                    if (blockedDates.includes(date)) {
                        dayElement.classList.add('lintas-blocked-day');
                        dayElement.title = 'Tanggal diblokir';
                    } else if (fullBookedDates.includes(date)) {
                        dayElement.classList.add('lintas-full-booked-day');
                        dayElement.title = 'Kuota seluruh sesi pada tanggal ini sudah penuh';
                    } else if (partialBookedDates.includes(date)) {
                        dayElement.classList.add('lintas-booked-day');
                        dayElement.title = 'Sebagian sesi terjadwal, sesi lain masih tersedia';
                    }
                },
                onChange: function (selectedDates, _dateString, instance) {
                    const selectedDate = selectedDates[0]
                        ? instance.formatDate(selectedDates[0], 'Y-m-d')
                        : null;

                    updateSelectedDate(selectedDates[0] || null);
                    updateSessionAvailability(selectedDate);
                },
            });
            updateSelectedDate(flatpickrInstance.selectedDates[0] || null);
            updateSessionAvailability(flatpickrInstance.selectedDates[0]
                ? flatpickrInstance.formatDate(flatpickrInstance.selectedDates[0], 'Y-m-d')
                : null);

            let isInitialCategorySync = true;

            function syncCategoryOptions(visitType) {
                const options = categoriesByType[visitType] || [];
                const targetValue = isInitialCategorySync ? initialCategory : categorySelect.value;
                isInitialCategorySync = false;

                categorySelect.innerHTML = '';

                const placeholderOption = document.createElement('option');
                placeholderOption.value = '';
                placeholderOption.textContent = '— Pilih Kategori Tamu —';
                categorySelect.appendChild(placeholderOption);

                options.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category;
                    option.textContent = category;
                    if (category === targetValue) {
                        option.selected = true;
                    }
                    categorySelect.appendChild(option);
                });

                if (!options.includes(targetValue)) {
                    categorySelect.value = '';
                }
            }

            function syncMode() {
                const selected = document.querySelector('input[name="visit_type"]:checked')?.value || 'studi_banding';
                const minimumDate = selected === 'studi_banding' ? minStudiBanding : todayDate;
                const previousDate = flatpickrInstance.selectedDates[0]
                    ? flatpickrInstance.formatDate(flatpickrInstance.selectedDates[0], 'Y-m-d')
                    : visitDateInput.value;

                syncCategoryOptions(selected);

                if (selected === 'studi_banding') {
                    secStudi.classList.remove('hidden');
                    secTamu.classList.add('hidden');
                    dateHint.textContent = `Minimal H-3 dari hari ini (${minStudiBanding}).`;
                    pdfMark.classList.remove('hidden');
                } else {
                    secStudi.classList.add('hidden');
                    secTamu.classList.remove('hidden');
                    dateHint.textContent = `Minimal hari ini (${todayDate}).`;
                    pdfMark.classList.add('hidden');
                }

                flatpickrInstance.set('minDate', minimumDate);

                if (previousDate && (
                    previousDate < minimumDate
                    || blockedDates.includes(previousDate)
                    || fullBookedDates.includes(previousDate)
                )) {
                    flatpickrInstance.clear();
                }
            }

            function syncRoutePreview() {
                const topicId = topicSelect.value;
                const data    = topicsData[topicId];
                if (!data || !data.routes.length) { routeBox.classList.add('hidden'); return; }
                routeDuration.textContent = `Estimasi ${data.minutes} menit`;
                routeSteps.innerHTML = data.routes.map((r, i) => {
                    const arrow = i < data.routes.length - 1
                        ? `<svg class="w-3 h-3 text-[#059669]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>`
                        : '';
                    return `<span class="inline-flex items-center gap-1 rounded-lg border border-[#A7F3D0] bg-white px-2 py-1 text-[11px] text-[#065F46]"><span class="font-mono font-bold text-[#059669] text-[10px]">${r.step}</span>${r.name}</span>${arrow}`;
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
