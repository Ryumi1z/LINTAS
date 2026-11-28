@extends('layouts.app')

@section('title', 'Tanggal Blokir')
@section('breadcrumb', 'Master Data / Tanggal Blokir')
@section('page_title', 'Tanggal Blokir')

@section('header_actions')
    <a href="{{ route('admin.blocked-dates.create') }}"
       class="inline-flex items-center rounded-md bg-[#09090B] px-3.5 py-2 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors">
        + Tambah Tanggal Blokir
    </a>
@endsection

@section('content')
    <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-medium uppercase tracking-wider text-[#71717A]">
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3">Alasan / Agenda</th>
                    <th class="px-5 py-3">Dibuat Oleh</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E4E4E7] text-sm">
                @forelse ($blockedDates as $item)
                    <tr class="hover:bg-[#FAFAFA]">
                        <td class="px-5 py-3.5 font-mono tabular-nums font-medium text-[#09090B]">
                            {{ $item->blocked_date->format('Y-m-d') }}
                        </td>
                        <td class="px-5 py-3.5 text-[#52525B]">{{ $item->reason }}</td>
                        <td class="px-5 py-3.5 text-[#71717A]">{{ $item->creator?->name ?? '—' }}</td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.blocked-dates.edit', $item) }}"
                               class="inline-flex items-center rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-2.5 py-1 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA]">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.blocked-dates.destroy', $item) }}" class="inline"
                                  onsubmit="return confirm('Hapus tanggal blokir ini?')">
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
                        <td colspan="4" class="px-5 py-8 text-center text-sm text-[#71717A]">
                            Belum ada tanggal yang diblokir.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
