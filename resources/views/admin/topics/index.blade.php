@extends('layouts.app')

@section('title', 'Topik & Rute Kunjungan')
@section('breadcrumb', 'Master Data / Topik & Rute Kunjungan')
@section('page_title', 'Topik & Rute Kunjungan')

@section('header_actions')
    <a href="{{ route('admin.topics.create') }}"
       class="inline-flex items-center rounded-md bg-[#09090B] px-3.5 py-2 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors">
        + Tambah Topik
    </a>
@endsection

@section('content')
    <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-medium uppercase tracking-wider text-[#71717A]">
                    <th class="px-5 py-3">Topik &amp; Kategori</th>
                    <th class="px-5 py-3">Alur Rute Lokasi</th>
                    <th class="px-5 py-3 text-right">Durasi</th>
                    <th class="px-5 py-3 text-center">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E4E4E7] text-sm">
                @forelse ($topics as $topic)
                    <tr class="hover:bg-[#FAFAFA]">
                        <td class="px-5 py-3.5 align-top">
                            <div class="font-medium text-[#09090B]">{{ $topic->name }}</div>
                            <div class="text-xs text-[#71717A] mt-0.5">{{ $topic->category }}</div>
                        </td>
                        <td class="px-5 py-3.5 align-top text-xs text-[#52525B]">
                            @if ($topic->locations->isNotEmpty())
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @foreach ($topic->locations as $loc)
                                        <span class="inline-flex items-center rounded border border-[#E4E4E7] bg-[#FAFAFA] px-2 py-0.5 text-[#09090B]">
                                            <span class="font-mono text-[#71717A] mr-1">{{ $loc->pivot->step_order }}.</span>
                                            {{ $loc->name }}
                                        </span>
                                        @if (! $loop->last)
                                            <span class="text-[#A1A1AA]">&rarr;</span>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <span class="text-[#71717A]">Belum ada rute lokasi</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 align-top text-right font-mono tabular-nums text-[#52525B] whitespace-nowrap">
                            {{ $topic->estimated_minutes }} mnt
                        </td>
                        <td class="px-5 py-3.5 align-top text-center">
                            @if ($topic->is_active)
                                <span class="inline-flex items-center rounded px-2 py-0.5 text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center rounded px-2 py-0.5 text-[11px] font-medium bg-[#FAFAFA] text-[#71717A] border border-[#E4E4E7]">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 align-top text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.topics.edit', $topic) }}"
                               class="inline-flex items-center rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-2.5 py-1 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA]">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.topics.destroy', $topic) }}" class="inline"
                                  onsubmit="return confirm('Hapus topik ini?')">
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
                            Belum ada data topik kunjungan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
