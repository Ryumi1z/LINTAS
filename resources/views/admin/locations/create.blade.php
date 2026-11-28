@extends('layouts.app')

@section('title', 'Tambah Lokasi Sekolah')
@section('breadcrumb', 'Master Data / Lokasi Sekolah / Tambah')
@section('page_title', 'Tambah Lokasi Sekolah')

@section('content')
    <div class="max-w-2xl bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-6">
        <form method="POST" action="{{ route('admin.locations.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                    Nama Lokasi <span class="text-red-600">*</span>
                </label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                       placeholder="Contoh: Lab PPLG"
                       class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
            </div>

            <div>
                <label for="area_or_building" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                    Area / Gedung
                </label>
                <input id="area_or_building" name="area_or_building" type="text" value="{{ old('area_or_building') }}"
                       placeholder="Contoh: Gedung Kompetensi Lantai 2"
                       class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
            </div>

            <div>
                <label for="description" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                    Keterangan
                </label>
                <textarea id="description" name="description" rows="3"
                          class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <div class="pt-3 border-t border-[#E4E4E7] flex items-center gap-3">
                <button type="submit"
                        class="rounded-md bg-[#09090B] px-4 py-2 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] cursor-pointer">
                    Simpan Lokasi
                </button>
                <a href="{{ route('admin.locations.index') }}"
                   class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-4 py-2 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA]">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
