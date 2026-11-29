<?php

namespace App\Exports;

use App\Models\VisitBooking;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class VisitBookingsExport implements FromQuery, ShouldAutoSize, WithCustomStartCell, WithEvents, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected int $rowNumber = 0;

    public function __construct(
        protected ?string $status = 'all',
        protected ?string $visitType = 'all',
        protected ?string $dateFrom = null,
        protected ?string $dateTo = null,
    ) {}

    public function title(): string
    {
        return 'Rekap Kunjungan';
    }

    public function startCell(): string
    {
        return 'A5';
    }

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
            'No.',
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
        $this->rowNumber++;

        $topicOrTarget = $booking->visit_type === 'studi_banding'
            ? ($booking->topic?->name ?? '—')
            : ($booking->target_person_or_unit ?? $booking->purpose_notes ?? '—');

        return [
            $this->rowNumber,
            $booking->booking_code,
            $booking->visit_type === 'studi_banding' ? 'Studi Banding' : 'Tamu Umum',
            $booking->institution_name,
            $booking->institution_category,
            $booking->pic_name,
            $booking->pic_phone,
            $booking->participant_count,
            $topicOrTarget,
            $booking->visit_date?->format('d/m/Y') ?? '—',
            $booking->visitSession?->session_name ?? '—',
            ucfirst($booking->status),
            $booking->rejection_reason ?? '—',
            $booking->badge_code ?? '—',
            $booking->checked_in_at?->format('H:i') ?? '—',
            $booking->checked_out_at?->format('H:i') ?? '—',
            $booking->verifier?->name ?? '—',
            $booking->verified_at?->format('d/m/Y H:i') ?? '—',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            5 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 10,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0F172A'],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->setCellValue('A1', 'REKAP DATA KUNJUNGAN TAMU & STUDI BANDING — LINTAS SMK WIKRAMA BOGOR');
                $sheet->mergeCells('A1:R1');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => '09090B']],
                ]);

                $filterSummary = sprintf(
                    'Dicetak: %s WIB  |  Filter Status: %s  |  Jenis Tamu: %s  |  Rentang: %s s/d %s',
                    now()->format('d/m/Y H:i'),
                    $this->status ?: 'all',
                    $this->visitType ?: 'all',
                    $this->dateFrom ?: '-',
                    $this->dateTo ?: '-'
                );
                $sheet->setCellValue('A2', $filterSummary);
                $sheet->mergeCells('A2:R2');
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['size' => 9.5, 'color' => ['rgb' => '52525B']],
                ]);

                $highestRow = max(5, $sheet->getHighestRow());
                $sheet->getStyle("A5:R{$highestRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D4D4D8'],
                        ],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                $sheet->getRowDimension(5)->setRowHeight(24);
            },
        ];
    }
}
