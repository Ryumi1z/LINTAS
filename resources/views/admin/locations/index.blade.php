@extends('layouts.app')

@section('title', 'Lokasi Sekolah')
@section('breadcrumb', 'Master Data / Lokasi Sekolah')
@section('page_title', 'Lokasi Sekolah')

@section('header_actions')
    <a href="{{ route('admin.locations.create') }}"
       class="inline-flex items-center gap-1.5 rounded-xl bg-[#059669] hover:bg-[#047857] px-4 py-2 text-xs font-semibold text-white transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Lokasi
    </a>
@endsection

@section('content')
    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-semibold uppercase tracking-widest text-[#64748B]">
                    <th class="px-5 py-3.5">Nama Lokasi</th>
                    <th class="px-5 py-3.5">Area / Gedung</th>
                    <th class="px-5 py-3.5">Keterangan</th>
                    <th class="px-5 py-3.5 text-right">Dipakai Rute</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0] text-sm">
                @forelse ($locations as $location)
                    <tr class="hover:bg-[#F8FAFC] transition-colors">
                        <td class="px-5 py-4 font-semibold text-[#0F172A]">{{ $location->name }}</td>
                        <td class="px-5 py-4 text-[#475569]">{{ $location->area_or_building ?? '—' }}</td>
                        <td class="px-5 py-4 text-[#64748B] max-w-xs truncate">{{ $location->description ?? '—' }}</td>
                        <td class="px-5 py-4 text-right font-mono tabular-nums font-semibold text-[#0F172A]">
                            <span class="inline-flex items-center rounded-full bg-[#F1F5F9] px-2.5 py-0.5 text-xs">{{ $location->routes_count }}</span>
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-1.5">
                            <a href="{{ route('admin.locations.edit', $location) }}"
                               class="inline-flex items-center rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1 text-xs font-medium text-[#0F172A] hover:bg-[#F1F5F9] transition-colors">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.locations.destroy', $location) }}" class="inline"
                                  onsubmit="return confirm('Hapus lokasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center rounded-lg border border-[#FECACA] bg-[#FEF2F2] px-2.5 py-1 text-xs font-medium text-[#991B1B] hover:bg-[#FEE2E2] cursor-pointer transition-colors">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center text-sm text-[#64748B]">
                            Belum ada data lokasi sekolah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
