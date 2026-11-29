@extends('layouts.app')

@section('title', 'Sesi Kunjungan')
@section('breadcrumb', 'Master Data / Sesi Kunjungan')
@section('page_title', 'Sesi Kunjungan')

@section('header_actions')
    <a href="{{ route('admin.visit-sessions.create') }}"
       class="inline-flex items-center gap-1.5 rounded-xl bg-[#059669] hover:bg-[#047857] px-4 py-2 text-xs font-semibold text-white transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Sesi
    </a>
@endsection

@section('content')
    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-semibold uppercase tracking-widest text-[#64748B]">
                    <th class="px-5 py-3.5">Nama Sesi</th>
                    <th class="px-5 py-3.5">Jam Mulai</th>
                    <th class="px-5 py-3.5">Jam Selesai</th>
                    <th class="px-5 py-3.5 text-right">Kuota Maks</th>
                    <th class="px-5 py-3.5 text-center">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0] text-sm">
                @forelse ($sessions as $session)
                    <tr class="hover:bg-[#F8FAFC] transition-colors">
                        <td class="px-5 py-4 font-semibold text-[#0F172A]">{{ $session->session_name }}</td>
                        <td class="px-5 py-4 font-mono tabular-nums text-xs text-[#475569]">{{ substr($session->start_time, 0, 5) }}</td>
                        <td class="px-5 py-4 font-mono tabular-nums text-xs text-[#475569]">{{ substr($session->end_time, 0, 5) }}</td>
                        <td class="px-5 py-4 text-right font-mono tabular-nums font-bold text-[#0F172A]">{{ $session->max_quota }}</td>
                        <td class="px-5 py-4 text-center">
                            @if ($session->is_active)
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
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-1.5">
                            <a href="{{ route('admin.visit-sessions.edit', $session) }}"
                               class="inline-flex items-center rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1 text-xs font-medium text-[#0F172A] hover:bg-[#F1F5F9] transition-colors">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.visit-sessions.destroy', $session) }}" class="inline"
                                  onsubmit="return confirm('Hapus sesi ini?')">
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
                        <td colspan="6" class="px-5 py-12 text-center text-sm text-[#64748B]">
                            Belum ada data sesi kunjungan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
