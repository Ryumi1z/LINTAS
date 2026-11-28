@extends('layouts.app')

@section('title', 'Riwayat & Log Status')
@section('breadcrumb', 'Operasional / Riwayat & Log Status')
@section('page_title', 'Riwayat Kunjungan & Log Status')

@section('content')
    <div class="bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-5 mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label for="filter-status" class="block text-[11px] font-medium uppercase tracking-wider text-[#71717A] mb-1">Status Baru</label>
                <select id="filter-status" class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs text-[#09090B]">
                    <option value="all">Semua Status</option>
                    <option value="pending">Pending</option>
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
        <table id="history-table" class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-[#E4E4E7] text-[11px] font-medium uppercase tracking-wider text-[#71717A]">
                    <th class="py-3 pr-4">Waktu</th>
                    <th class="py-3 pr-4">Kode Booking</th>
                    <th class="py-3 pr-4">Instansi / Tamu</th>
                    <th class="py-3 pr-4">Perubahan Status</th>
                    <th class="py-3 pr-4">Catatan / Alasan</th>
                    <th class="py-3">Oleh</th>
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
            const table = $('#history-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('admin.history.index') }}',
                    data: function (d) {
                        d.status = $('#filter-status').val();
                        d.visit_type = $('#filter-type').val();
                        d.date_from = $('#filter-from').val();
                        d.date_to = $('#filter-to').val();
                    }
                },
                order: [[0, 'desc']],
                columns: [
                    { data: 'created_at', name: 'created_at' },
                    { data: 'booking_code', name: 'booking.booking_code', orderable: false },
                    { data: 'institution', name: 'booking.institution_name', orderable: false },
                    { data: 'status_change', name: 'new_status' },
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
