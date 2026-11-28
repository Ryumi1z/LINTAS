<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Booking Resmi — {{ $booking->booking_code }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #09090B;
            margin: 0;
            padding: 24px;
            line-height: 1.5;
        }
        .header {
            border-bottom: 2px solid #09090B;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header-title {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .header-sub {
            font-size: 10px;
            color: #52525B;
            margin-top: 2px;
        }
        .doc-title-row {
            display: table;
            width: 100%;
            margin-bottom: 18px;
            border: 1px solid #E4E4E7;
            background-color: #FAFAFA;
            padding: 12px 14px;
        }
        .doc-title-left {
            display: table-cell;
            vertical-align: middle;
        }
        .doc-title-right {
            display: table-cell;
            text-align: right;
            vertical-align: middle;
        }
        .label-xs {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #71717A;
        }
        .booking-code {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 16px;
            font-weight: bold;
            margin-top: 2px;
        }
        .status-badge {
            display: inline-block;
            border: 1px solid #09090B;
            background-color: #09090B;
            color: #FFFFFF;
            font-size: 10px;
            font-weight: bold;
            padding: 4px 10px;
            letter-spacing: 0.8px;
        }
        table.info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        table.info-table th,
        table.info-table td {
            border: 1px solid #E4E4E7;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
        }
        table.info-table th {
            width: 32%;
            background-color: #FAFAFA;
            font-size: 10px;
            text-transform: uppercase;
            color: #52525B;
            font-weight: bold;
        }
        .section-title {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #09090B;
            border-bottom: 1px solid #E4E4E7;
            padding-bottom: 4px;
            margin-bottom: 10px;
        }
        .route-list {
            margin: 0;
            padding-left: 18px;
        }
        .route-list li {
            margin-bottom: 4px;
        }
        .footer {
            margin-top: 28px;
            border-top: 1px solid #E4E4E7;
            padding-top: 12px;
            font-size: 9.5px;
            color: #52525B;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-title">LINTAS — SMK Wikrama Bogor</div>
        <div class="header-sub">Layanan Integrasi Tamu &amp; Studi Banding | Jl. Raya Wangun, Sindangsari, Bogor Timur, Kota Bogor</div>
    </div>

    <div class="doc-title-row">
        <div class="doc-title-left">
            <div class="label-xs">Bukti Booking Resmi Kunjungan</div>
            <div class="booking-code">{{ $booking->booking_code }}</div>
        </div>
        <div class="doc-title-right">
            <span class="status-badge">APPROVED</span>
        </div>
    </div>

    <div class="section-title">Informasi Pemohon &amp; Jadwal</div>
    <table class="info-table">
        <tr>
            <th>Jenis Tamu</th>
            <td>{{ $booking->visit_type === 'studi_banding' ? 'Studi Banding' : 'Tamu Umum' }}</td>
        </tr>
        <tr>
            <th>Instansi / Asal Tamu</th>
            <td>{{ $booking->institution_name }} ({{ $booking->institution_category }})</td>
        </tr>
        <tr>
            <th>Penanggung Jawab (PIC)</th>
            <td>{{ $booking->pic_name }} — {{ $booking->pic_phone }}</td>
        </tr>
        <tr>
            <th>Jumlah Peserta</th>
            <td>{{ $booking->participant_count }} orang</td>
        </tr>
        <tr>
            <th>Tanggal Kunjungan</th>
            <td>{{ $booking->visit_date?->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <th>Sesi Kunjungan</th>
            <td>
                {{ $booking->visitSession?->session_name }}
                ({{ substr($booking->visitSession?->start_time ?? '', 0, 5) }} – {{ substr($booking->visitSession?->end_time ?? '', 0, 5) }} WIB)
            </td>
        </tr>
    </table>

    @if ($booking->visit_type === 'studi_banding' && $booking->topic)
        <div class="section-title">Topik &amp; Rekomendasi Rute Lokasi</div>
        <table class="info-table">
            <tr>
                <th>Topik Kunjungan</th>
                <td>{{ $booking->topic->name }} (Estimasi: {{ $booking->topic->estimated_minutes }} menit)</td>
            </tr>
            <tr>
                <th>Urutan Rute Lokasi</th>
                <td>
                    @if ($booking->topic->locations->isNotEmpty())
                        <ol class="route-list">
                            @foreach ($booking->topic->locations as $loc)
                                <li>{{ $loc->name }} {{ $loc->area_or_building ? '(' . $loc->area_or_building . ')' : '' }}</li>
                            @endforeach
                        </ol>
                    @else
                        —
                    @endif
                </td>
            </tr>
        </table>
    @else
        <div class="section-title">Tujuan Kunjungan Tamu Umum</div>
        <table class="info-table">
            <tr>
                <th>Orang / Unit Tujuan</th>
                <td>{{ $booking->target_person_or_unit ?? '—' }}</td>
            </tr>
            <tr>
                <th>Keperluan</th>
                <td>{{ $booking->purpose_notes ?? '—' }}</td>
            </tr>
        </table>
    @endif

    <div class="section-title">Pengesahan &amp; Verifikasi</div>
    <table class="info-table">
        <tr>
            <th>Status Pengajuan</th>
            <td><strong>APPROVED</strong> (Disetujui)</td>
        </tr>
        <tr>
            <th>Diverifikasi Oleh</th>
            <td>{{ $booking->verifier?->name ?? 'Admin Humas' }}</td>
        </tr>
        <tr>
            <th>Waktu Verifikasi</th>
            <td>{{ $booking->verified_at?->format('d/m/Y H:i') ?? '—' }} WIB</td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini diterbitkan secara resmi oleh sistem LINTAS SMK Wikrama Bogor. Harap tunjukkan Kode Booking atau dokumen ini kepada Petugas Resepsionis saat tiba di sekolah.
    </div>
</body>
</html>
