@extends('layouts.app')

@section('title', 'Edit Tanggal Blokir')
@section('breadcrumb', 'Master Data / Tanggal Blokir / Edit')
@section('page_title', 'Edit Tanggal Blokir')

@section('content')
    @php
        $inputCls = 'w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/10 outline-none transition';
        $labelCls = 'block text-xs font-semibold uppercase tracking-wider text-[#475569] mb-1.5';
    @endphp

    <div class="max-w-2xl bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('admin.blocked-dates.update', $blockedDate) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="blocked_date" class="{{ $labelCls }}">
                    Tanggal <span class="text-red-500">*</span>
                </label>
                <input id="blocked_date" name="blocked_date" type="date"
                       value="{{ old('blocked_date', $blockedDate->blocked_date->format('Y-m-d')) }}" required
                       class="{{ $inputCls }} font-mono">
            </div>

            <div>
                <label for="reason" class="{{ $labelCls }}">
                    Alasan / Agenda Internal <span class="text-red-500">*</span>
                </label>
                <input id="reason" name="reason" type="text" value="{{ old('reason', $blockedDate->reason) }}" required
                       class="{{ $inputCls }}">
            </div>

            <div class="pt-4 border-t border-[#E2E8F0] flex items-center gap-3">
                <button type="submit"
                        class="rounded-xl bg-[#059669] hover:bg-[#047857] px-5 py-2.5 text-xs font-semibold text-white cursor-pointer transition-colors">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.blocked-dates.index') }}"
                   class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-2.5 text-xs font-medium text-[#475569] hover:bg-[#F8FAFC] transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
