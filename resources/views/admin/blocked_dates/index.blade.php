@extends('layouts.app')

@section('title', 'Tanggal Blokir')
@section('breadcrumb', 'Master Data / Tanggal Blokir')
@section('page_title', 'Tanggal Blokir')

@section('header_actions')
    <a href="{{ route('admin.blocked-dates.create') }}"
       class="inline-flex items-center gap-1.5 rounded-xl bg-[#059669] hover:bg-[#047857] px-4 py-2 text-xs font-semibold text-white transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Tanggal Blokir
    </a>
@endsection

@section('content')
    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-semibold uppercase tracking-widest text-[#64748B]">
                    <th class="px-5 py-3.5">Tanggal</th>
                    <th class="px-5 py-3.5">Alasan / Agenda</th>
                    <th class="px-5 py-3.5">Dibuat Oleh</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0] text-sm">
                @forelse ($blockedDates as $item)
                    <tr class="hover:bg-[#F8FAFC] transition-colors">
                        <td class="px-5 py-4 font-mono tabular-nums font-bold text-[#0F172A]">
                            <span class="inline-flex items-center rounded-lg bg-[#FEF2F2] border border-[#FECACA] px-2.5 py-1 text-xs text-[#991B1B]">
                                {{ $item->blocked_date->format('Y-m-d') }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-[#475569]">{{ $item->reason }}</td>
                        <td class="px-5 py-4 text-xs text-[#64748B]">{{ $item->creator?->name ?? '—' }}</td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-1.5">
                            <a href="{{ route('admin.blocked-dates.edit', $item) }}"
                               class="inline-flex items-center rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1 text-xs font-medium text-[#0F172A] hover:bg-[#F1F5F9] transition-colors">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.blocked-dates.destroy', $item) }}" class="inline"
                                  onsubmit="return confirm('Hapus tanggal blokir ini?')">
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
                        <td colspan="4" class="px-5 py-12 text-center text-sm text-[#64748B]">
                            Belum ada tanggal yang diblokir.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
