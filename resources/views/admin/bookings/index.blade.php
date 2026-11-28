@extends('layouts.app')

@section('title', 'Antrean Pengajuan')
@section('breadcrumb', 'Operasional / Antrean Pengajuan')
@section('page_title', 'Antrean Pengajuan Kunjungan')

@section('header_actions')
    <button type="button" id="btn-export-excel"
            class="inline-flex items-center rounded-md bg-[#09090B] px-3.5 py-2 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] transition-colors cursor-pointer">
        Export Excel
    </button>
@endsection

@section('content')
    <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-5 mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label for="filter-status" class="block text-[11px] font-medium uppercase tracking-wider text-[#71717A] mb-1">Status</label>
                <select id="filter-status" class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs text-[#09090B]">
                    <option value="all">Semua Status</option>
                    <option value="pending" selected>Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
            <div>
                <label for="filter-type" class="block text-[11px] font-medium uppercase tracking-wider text-[#71717A] mb-1">Jenis Tamu</label>
                <select id="filter-type" class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs text-[#09090B]">
                    <option value="all">Semua Jenis</option>
                    <option value="studi_banding">Studi Banding</option>
                    <option value="tamu_umum">Tamu Umum</option>
                </select>
            </div>
            <div>
                <label for="filter-from" class="block text-[11px] font-medium uppercase tracking-wider text-[#71717A] mb-1">Dari Tanggal</label>
                <input id="filter-from" type="date" class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs font-mono text-[#09090B]">
            </div>
            <div>
                <label for="filter-to" class="block text-[11px] font-medium uppercase tracking-wider text-[#71717A] mb-1">Sampai Tanggal</label>
                <input id="filter-to" type="date" class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs font-mono text-[#09090B]">
            </div>
        </div>
    </div>

    <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-5 overflow-x-auto">
        <table id="bookings-table" class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-[#E4E4E7] text-[11px] font-medium uppercase tracking-wider text-[#71717A]">
                    <th class="py-3 pr-4">Kode</th>
                    <th class="py-3 pr-4">Jenis</th>
                    <th class="py-3 pr-4">Pemohon / PIC</th>
                    <th class="py-3 pr-4">Topik / Tujuan</th>
                    <th class="py-3 pr-4">Jadwal</th>
                    <th class="py-3 pr-4">Status</th>
                    <th class="py-3 text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script>
        $(function () {
            const table = $('#bookings-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('admin.bookings.index') }}',
                    data: function (d) {
                        d.status = $('#filter-status').val();
                        d.visit_type = $('#filter-type').val();
                        d.date_from = $('#filter-from').val();
                        d.date_to = $('#filter-to').val();
                    }
                },
                order: [[0, 'desc']],
                columns: [
                    { data: 'booking_code', name: 'booking_code' },
                    { data: 'type_label', name: 'visit_type' },
                    { data: 'guest_info', name: 'institution_name' },
                    { data: 'topic_or_purpose', name: 'topic_id', orderable: false },
                    { data: 'schedule', name: 'visit_date' },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' }
                ]
            });

            $('#filter-status, #filter-type, #filter-from, #filter-to').on('change', function () {
                table.ajax.reload();
            });

            $('#btn-export-excel').on('click', function () {
                const params = new URLSearchParams({
                    status: $('#filter-status').val(),
                    visit_type: $('#filter-type').val(),
                    date_from: $('#filter-from').val(),
                    date_to: $('#filter-to').val(),
                });
                window.location.href = '{{ route('admin.bookings.export-excel') }}?' + params.toString();
            });
        });
    </script>
@endpush
