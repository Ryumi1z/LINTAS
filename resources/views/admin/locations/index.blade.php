@extends('layouts.app')

@section('title', 'Lokasi Sekolah')
@section('breadcrumb', 'Master Data / Lokasi Sekolah')
@section('page_title', 'Lokasi Sekolah')

@section('header_actions')
    <a href="{{ route('admin.locations.create') }}"
       class="inline-flex items-center rounded-md bg-[#09090B] px-3.5 py-2 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors">
        + Tambah Lokasi
    </a>
@endsection

@section('content')
    <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-medium uppercase tracking-wider text-[#71717A]">
                    <th class="px-5 py-3">Nama Lokasi</th>
                    <th class="px-5 py-3">Area / Gedung</th>
                    <th class="px-5 py-3">Keterangan</th>
                    <th class="px-5 py-3 text-right">Dipakai Rute</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E4E4E7] text-sm">
                @forelse ($locations as $location)
                    <tr class="hover:bg-[#FAFAFA]">
                        <td class="px-5 py-3.5 font-medium text-[#09090B]">{{ $location->name }}</td>
                        <td class="px-5 py-3.5 text-[#52525B]">{{ $location->area_or_building ?? '—' }}</td>
                        <td class="px-5 py-3.5 text-[#71717A] max-w-xs truncate">{{ $location->description ?? '—' }}</td>
                        <td class="px-5 py-3.5 text-right font-mono tabular-nums text-[#52525B]">{{ $location->routes_count }}</td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.locations.edit', $location) }}"
                               class="inline-flex items-center rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-2.5 py-1 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA]">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.locations.destroy', $location) }}" class="inline"
                                  onsubmit="return confirm('Hapus lokasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center rounded-md border border-red-200 bg-[#FFFFFF] px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-50 cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-[#71717A]">
                            Belum ada data lokasi sekolah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
