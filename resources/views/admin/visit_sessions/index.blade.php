@extends('layouts.app')

@section('title', 'Sesi Kunjungan')
@section('breadcrumb', 'Master Data / Sesi Kunjungan')
@section('page_title', 'Sesi Kunjungan')

@section('header_actions')
    <a href="{{ route('admin.visit-sessions.create') }}"
       class="inline-flex items-center rounded-md bg-[#09090B] px-3.5 py-2 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors">
        + Tambah Sesi
    </a>
@endsection

@section('content')
    <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-[11px] font-medium uppercase tracking-wider text-[#71717A]">
                    <th class="px-5 py-3">Nama Sesi</th>
                    <th class="px-5 py-3">Jam Mulai</th>
                    <th class="px-5 py-3">Jam Selesai</th>
                    <th class="px-5 py-3 text-right">Kuota Maks</th>
                    <th class="px-5 py-3 text-center">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E4E4E7] text-sm">
                @forelse ($sessions as $session)
                    <tr class="hover:bg-[#FAFAFA]">
                        <td class="px-5 py-3.5 font-medium text-[#09090B]">{{ $session->session_name }}</td>
                        <td class="px-5 py-3.5 font-mono tabular-nums text-[#52525B]">{{ substr($session->start_time, 0, 5) }}</td>
                        <td class="px-5 py-3.5 font-mono tabular-nums text-[#52525B]">{{ substr($session->end_time, 0, 5) }}</td>
                        <td class="px-5 py-3.5 text-right font-mono tabular-nums text-[#09090B]">{{ $session->max_quota }}</td>
                        <td class="px-5 py-3.5 text-center">
                            @if ($session->is_active)
                                <span class="inline-flex items-center rounded px-2 py-0.5 text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center rounded px-2 py-0.5 text-[11px] font-medium bg-[#FAFAFA] text-[#71717A] border border-[#E4E4E7]">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.visit-sessions.edit', $session) }}"
                               class="inline-flex items-center rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-2.5 py-1 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA]">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.visit-sessions.destroy', $session) }}" class="inline"
                                  onsubmit="return confirm('Hapus sesi ini?')">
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
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-[#71717A]">
                            Belum ada data sesi kunjungan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
