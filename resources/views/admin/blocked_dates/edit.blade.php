@extends('layouts.app')

@section('title', 'Edit Tanggal Blokir')
@section('breadcrumb', 'Master Data / Tanggal Blokir / Edit')
@section('page_title', 'Edit Tanggal Blokir')

@section('content')
    <div class="max-w-2xl bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-6">
        <form method="POST" action="{{ route('admin.blocked-dates.update', $blockedDate) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="blocked_date" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                    Tanggal <span class="text-red-600">*</span>
                </label>
                <input id="blocked_date" name="blocked_date" type="date"
                       value="{{ old('blocked_date', $blockedDate->blocked_date->format('Y-m-d')) }}" required
                       class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm font-mono text-[#09090B] focus:border-[#09090B] focus:outline-none">
            </div>

            <div>
                <label for="reason" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                    Alasan / Agenda Internal <span class="text-red-600">*</span>
                </label>
                <input id="reason" name="reason" type="text" value="{{ old('reason', $blockedDate->reason) }}" required
                       class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
            </div>

            <div class="pt-3 border-t border-[#E4E4E7] flex items-center gap-3">
                <button type="submit"
                        class="rounded-md bg-[#09090B] px-4 py-2 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] cursor-pointer">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.blocked-dates.index') }}"
                   class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-4 py-2 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA]">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
