@extends('layouts.app')

@section('title', 'Tambah Sesi Kunjungan')
@section('breadcrumb', 'Master Data / Sesi Kunjungan / Tambah')
@section('page_title', 'Tambah Sesi Kunjungan')

@section('content')
    <div class="max-w-2xl bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-6">
        <form method="POST" action="{{ route('admin.visit-sessions.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="session_name" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                    Nama Sesi <span class="text-red-600">*</span>
                </label>
                <input id="session_name" name="session_name" type="text" value="{{ old('session_name') }}" required
                       placeholder="Contoh: Sesi 1 Pagi"
                       class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="start_time" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Jam Mulai <span class="text-red-600">*</span>
                    </label>
                    <input id="start_time" name="start_time" type="time" value="{{ old('start_time', '08:30') }}" required
                           class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm font-mono text-[#09090B] focus:border-[#09090B] focus:outline-none">
                </div>
                <div>
                    <label for="end_time" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Jam Selesai <span class="text-red-600">*</span>
                    </label>
                    <input id="end_time" name="end_time" type="time" value="{{ old('end_time', '11:30') }}" required
                           class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm font-mono text-[#09090B] focus:border-[#09090B] focus:outline-none">
                </div>
            </div>

            <div>
                <label for="max_quota" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                    Kuota Maksimal (Rombongan) <span class="text-red-600">*</span>
                </label>
                <input id="max_quota" name="max_quota" type="number" min="1" value="{{ old('max_quota', 2) }}" required
                       class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm font-mono text-[#09090B] focus:border-[#09090B] focus:outline-none">
            </div>

            <div class="flex items-center gap-2">
                <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-[#E4E4E7] text-[#09090B] focus:ring-0">
                <label for="is_active" class="text-sm text-[#09090B]">Sesi aktif</label>
            </div>

            <div class="pt-3 border-t border-[#E4E4E7] flex items-center gap-3">
                <button type="submit"
                        class="rounded-md bg-[#09090B] px-4 py-2 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] cursor-pointer">
                    Simpan Sesi
                </button>
                <a href="{{ route('admin.visit-sessions.index') }}"
                   class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-4 py-2 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA]">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
