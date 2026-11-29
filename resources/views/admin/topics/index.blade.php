@extends('layouts.app')

@section('title', 'Topik & Rute Kunjungan')
@section('breadcrumb', 'Master Data / Topik & Rute Kunjungan')
@section('page_title', 'Topik & Rute Kunjungan')

@section('header_actions')
    <a href="{{ route('admin.topics.create') }}"
       class="inline-flex items-center gap-1.5 rounded-xl bg-[#059669] hover:bg-[#047857] px-4 py-2 text-xs font-semibold text-white transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Topik
    </a>
@endsection

@section('content')
    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-semibold uppercase tracking-widest text-[#64748B]">
                    <th class="px-5 py-3.5">Topik &amp; Kategori</th>
                    <th class="px-5 py-3.5">Alur Rute Lokasi</th>
                    <th class="px-5 py-3.5 text-right">Durasi</th>
                    <th class="px-5 py-3.5 text-center">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0] text-sm">
                @forelse ($topics as $topic)
                    <tr class="hover:bg-[#F8FAFC] transition-colors">
                        <td class="px-5 py-4 align-top">
                            <div class="font-semibold text-[#0F172A]">{{ $topic->name }}</div>
                            <span class="inline-flex items-center rounded-full bg-[#F1F5F9] border border-[#E2E8F0] px-2 py-0.5 text-[11px] text-[#475569] mt-1">
                                {{ $topic->category }}
                            </span>
                        </td>
                        <td class="px-5 py-4 align-top text-xs">
                            @if ($topic->locations->isNotEmpty())
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @foreach ($topic->locations as $loc)
                                        <div class="flex items-center gap-1">
                                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-2 py-1 text-[11px] text-[#0F172A]">
                                                <span class="w-4 h-4 rounded-full bg-[#059669]/10 text-[#059669] font-mono font-bold text-[10px] inline-flex items-center justify-center">
                                                    {{ $loc->pivot->step_order }}
                                                </span>
                                                {{ $loc->name }}
                                            </span>
                                            @if (! $loop->last)
                                                <svg class="w-3 h-3 text-[#CBD5E1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-[#94A3B8] italic">Belum ada rute lokasi</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 align-top text-right font-mono tabular-nums text-xs font-semibold text-[#475569] whitespace-nowrap">
                            {{ $topic->estimated_minutes }} mnt
                        </td>
                        <td class="px-5 py-4 align-top text-center">
                            @if ($topic->is_active)
                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#059669]"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold bg-[#F1F5F9] text-[#64748B] border border-[#E2E8F0]">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4 align-top text-right whitespace-nowrap space-x-1.5">
                            <a href="{{ route('admin.topics.edit', $topic) }}"
                               class="inline-flex items-center rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1 text-xs font-medium text-[#0F172A] hover:bg-[#F1F5F9] transition-colors">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.topics.destroy', $topic) }}" class="inline"
                                  onsubmit="return confirm('Hapus topik ini?')">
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
                            Belum ada data topik kunjungan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
