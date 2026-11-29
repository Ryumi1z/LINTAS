@extends('layouts.app')

@section('title', 'Riwayat & Log Status')
@section('breadcrumb', 'Operasional / Riwayat & Log Status')
@section('page_title', 'Riwayat Kunjungan & Log Status')

@section('content')
    {{-- Filter Bar --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 mb-5 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-widest text-[#64748B] mb-3">Filter Log</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @php $selCls = "w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-xs text-[#0F172A] focus:border-[#059669] outline-none transition"; @endphp
            <div>
                <label for="filter-status" class="block text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Status Baru</label>
                <select id="filter-status" class="{{ $selCls }}">
                    <option value="all">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
            <div>
                <label for="filter-type" class="block text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Jenis Tamu</label>
                <select id="filter-type" class="{{ $selCls }}">
                    <option value="all">Semua Jenis</option>
                    <option value="studi_banding">Studi Banding</option>
                    <option value="tamu_umum">Tamu Umum</option>
                </select>
            </div>
            <div>
                <label for="filter-from" class="block text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Dari Tanggal</label>
                <input id="filter-from" type="date" class="{{ $selCls }} font-mono">
            </div>
            <div>
                <label for="filter-to" class="block text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8] mb-1.5">Sampai Tanggal</label>
                <input id="filter-to" type="date" class="{{ $selCls }} font-mono">
            </div>
        </div>
    </div>

    {{-- DataTable --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 overflow-x-auto shadow-sm">
        <table id="history-table" class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-[#E2E8F0] text-[11px] font-semibold uppercase tracking-widest text-[#64748B] bg-[#F8FAFC]">
                    <th class="py-3.5 pr-4 pl-2">Waktu</th>
                    <th class="py-3.5 pr-4">Kode Booking</th>
                    <th class="py-3.5 pr-4">Instansi / Tamu</th>
                    <th class="py-3.5 pr-4">Perubahan Status</th>
                    <th class="py-3.5 pr-4">Catatan / Alasan</th>
                    <th class="py-3.5 pr-2">Oleh</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <style>
        .dataTables_wrapper { font-size: 13px; color: #0F172A; }
        .dataTables_wrapper .dataTables_filter label { display: flex; align-items: center; gap: 8px; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: #64748B; }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #E2E8F0; border-radius: 10px; padding: 7px 12px;
            font-size: 12px; color: #0F172A; background: #F8FAFC; outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #059669; box-shadow: 0 0 0 3px rgba(5,150,105,0.1);
        }
        .dataTables_wrapper .dataTables_length label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: #64748B; }
        .dataTables_wrapper .dataTables_length select { border: 1px solid #E2E8F0; border-radius: 8px; padding: 5px 10px; font-size: 12px; color: #0F172A; background: #F8FAFC; outline: none; }
        .dataTables_wrapper .dataTables_info { font-size: 11px; color: #94A3B8; padding-top: 10px; }
        .dataTables_wrapper .dataTables_paginate { padding-top: 10px; }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 8px !important; border: 1px solid transparent !important;
            padding: 5px 10px !important; font-size: 12px !important; font-weight: 500 !important; color: #475569 !important; transition: all 0.15s;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover { background: #F1F5F9 !important; color: #0F172A !important; border-color: #E2E8F0 !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover { background: #0F172A !important; color: #fff !important; border-color: #0F172A !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled { color: #CBD5E1 !important; }
        .dataTables_wrapper .dataTables_processing { border: 1px solid #E2E8F0; border-radius: 12px; background: white !important; font-size: 12px; font-weight: 600; color: #64748B; padding: 16px 24px !important; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        table.dataTable thead th { border-bottom: 1px solid #E2E8F0 !important; padding-bottom: 12px; }
        table.dataTable tbody tr td { padding: 12px 8px 12px 0; border-bottom: 1px solid #F1F5F9; vertical-align: middle; }
        table.dataTable tbody tr:hover td { background: #F8FAFC; }
        table.dataTable.no-footer { border-bottom: none !important; }
    </style>
    <script>
        $(function () {
            const table = $('#history-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('admin.history.index') }}',
                    data: function (d) {
                        d.status     = $('#filter-status').val();
                        d.visit_type = $('#filter-type').val();
                        d.date_from  = $('#filter-from').val();
                        d.date_to    = $('#filter-to').val();
                    }
                },
                order: [[0, 'desc']],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ baris',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    paginate: { previous: '&larr;', next: '&rarr;' },
                    processing: 'Memuat data...',
                    zeroRecords: 'Tidak ada log yang cocok',
                },
                columns: [
                    { data: 'created_at',   name: 'created_at' },
                    { data: 'booking_code', name: 'booking.booking_code', orderable: false },
                    { data: 'institution',  name: 'booking.institution_name', orderable: false },
                    { data: 'status_change',name: 'new_status' },
                    { data: 'notes_or_reason', name: 'notes_or_reason' },
                    { data: 'actor', name: 'changer.name', orderable: false }
                ]
            });

            $('#filter-status, #filter-type, #filter-from, #filter-to').on('change', function () {
                table.ajax.reload();
            });
        });
    </script>
@endpush
