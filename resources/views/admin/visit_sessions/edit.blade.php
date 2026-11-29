@extends('layouts.app')

@section('title', 'Edit Sesi Kunjungan')
@section('breadcrumb', 'Master Data / Sesi Kunjungan / Edit')
@section('page_title', 'Edit Sesi Kunjungan')

@section('content')
    @php
        $inputCls = 'w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/10 outline-none transition';
        $labelCls = 'block text-xs font-semibold uppercase tracking-wider text-[#475569] mb-1.5';
    @endphp

    <div class="max-w-2xl bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('admin.visit-sessions.update', $visitSession) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="session_name" class="{{ $labelCls }}">
                    Nama Sesi <span class="text-red-500">*</span>
                </label>
                <input id="session_name" name="session_name" type="text" value="{{ old('session_name', $visitSession->session_name) }}" required
                       class="{{ $inputCls }}">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="start_time" class="{{ $labelCls }}">
                        Jam Mulai <span class="text-red-500">*</span>
                    </label>
                    <input id="start_time" name="start_time" type="time" value="{{ old('start_time', substr($visitSession->start_time, 0, 5)) }}" required
                           class="{{ $inputCls }} font-mono">
                </div>
                <div>
                    <label for="end_time" class="{{ $labelCls }}">
                        Jam Selesai <span class="text-red-500">*</span>
                    </label>
                    <input id="end_time" name="end_time" type="time" value="{{ old('end_time', substr($visitSession->end_time, 0, 5)) }}" required
                           class="{{ $inputCls }} font-mono">
                </div>
            </div>

            <div>
                <label for="max_quota" class="{{ $labelCls }}">
                    Kuota Maksimal (Rombongan) <span class="text-red-500">*</span>
                </label>
                <input id="max_quota" name="max_quota" type="number" min="1" value="{{ old('max_quota', $visitSession->max_quota) }}" required
                       class="{{ $inputCls }} font-mono">
            </div>

            <div class="flex items-center gap-2.5">
                <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $visitSession->is_active) ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-[#CBD5E1] text-[#059669] focus:ring-[#059669]">
                <label for="is_active" class="text-sm font-medium text-[#0F172A]">Sesi aktif</label>
            </div>

            <div class="pt-4 border-t border-[#E2E8F0] flex items-center gap-3">
                <button type="submit"
                        class="rounded-xl bg-[#059669] hover:bg-[#047857] px-5 py-2.5 text-xs font-semibold text-white cursor-pointer transition-colors">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.visit-sessions.index') }}"
                   class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-2.5 text-xs font-medium text-[#475569] hover:bg-[#F8FAFC] transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
