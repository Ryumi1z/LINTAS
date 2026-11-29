@extends('layouts.app')

@section('title', 'Edit Lokasi Sekolah')
@section('breadcrumb', 'Master Data / Lokasi Sekolah / Edit')
@section('page_title', 'Edit Lokasi Sekolah')

@section('content')
    @php
        $inputCls = 'w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/10 outline-none transition';
        $labelCls = 'block text-xs font-semibold uppercase tracking-wider text-[#475569] mb-1.5';
    @endphp

    <div class="max-w-2xl bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('admin.locations.update', $location) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="{{ $labelCls }}">
                    Nama Lokasi <span class="text-red-500">*</span>
                </label>
                <input id="name" name="name" type="text" value="{{ old('name', $location->name) }}" required class="{{ $inputCls }}">
            </div>

            <div>
                <label for="area_or_building" class="{{ $labelCls }}">Area / Gedung</label>
                <input id="area_or_building" name="area_or_building" type="text" value="{{ old('area_or_building', $location->area_or_building) }}" class="{{ $inputCls }}">
            </div>

            <div>
                <label for="description" class="{{ $labelCls }}">Keterangan</label>
                <textarea id="description" name="description" rows="3" class="{{ $inputCls }}">{{ old('description', $location->description) }}</textarea>
            </div>

            <div class="pt-4 border-t border-[#E2E8F0] flex items-center gap-3">
                <button type="submit"
                        class="rounded-xl bg-[#059669] hover:bg-[#047857] px-5 py-2.5 text-xs font-semibold text-white cursor-pointer transition-colors">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.locations.index') }}"
                   class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-2.5 text-xs font-medium text-[#475569] hover:bg-[#F8FAFC] transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
