<?php

namespace App\Exports;

use App\Models\VisitBooking;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class VisitBookingsExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(
        protected ?string $status = 'all',
        protected ?string $visitType = 'all',
        protected ?string $dateFrom = null,
        protected ?string $dateTo = null,
    ) {}

    public function query(): Builder
    {
        $query = VisitBooking::with(['topic', 'visitSession', 'verifier'])
            ->orderByDesc('visit_date')
            ->orderByDesc('id');

        if ($this->status && $this->status !== 'all') {
            $query->where('status', $this->status);
        }

        if ($this->visitType && $this->visitType !== 'all') {
            $query->where('visit_type', $this->visitType);
        }

        if ($this->dateFrom) {
            $query->whereDate('visit_date', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('visit_date', '<=', $this->dateTo);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Kode Booking',
            'Jenis Tamu',
            'Asal / Instansi',
            'Kategori',
            'Nama PIC',
            'No. Telepon',
            'Jumlah Peserta',
            'Topik / Target Orang & Unit',
            'Tanggal Kunjungan',
            'Sesi Kunjungan',
            'Status',
            'Alasan Penolakan',
            'Kode Kalung Tamu',
            'Waktu Check-in',
            'Waktu Check-out',
            'Diverifikasi Oleh',
            'Waktu Verifikasi',
        ];
    }

    /**
     * @param  VisitBooking  $booking
     */
    public function map($booking): array
    {
        $topicOrTarget = $booking->visit_type === 'studi_banding'
            ? ($booking->topic?->name ?? '-')
            : ($booking->target_person_or_unit ?? $booking->purpose_notes ?? '-');

        return [
            $booking->booking_code,
            $booking->visit_type === 'studi_banding' ? 'Studi Banding' : 'Tamu Umum',
            $booking->institution_name,
            $booking->institution_category,
            $booking->pic_name,
            $booking->pic_phone,
            $booking->participant_count,
            $topicOrTarget,
            $booking->visit_date?->format('Y-m-d') ?? '-',
            $booking->visitSession?->session_name ?? '-',
            strtoupper($booking->status),
            $booking->rejection_reason ?? '-',
            $booking->badge_code ?? '-',
            $booking->checked_in_at?->format('Y-m-d H:i') ?? '-',
            $booking->checked_out_at?->format('Y-m-d H:i') ?? '-',
            $booking->verifier?->name ?? '-',
            $booking->verified_at?->format('Y-m-d H:i') ?? '-',
        ];
    }
}
