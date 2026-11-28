<?php

namespace App\Http\Controllers\Admin;

use App\Exports\VisitBookingsExport;
use App\Http\Controllers\Controller;
use App\Models\VisitBooking;
use App\Models\VisitStatusLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Yajra\DataTables\Facades\DataTables;

class BookingVerificationController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = VisitBooking::with(['topic', 'visitSession'])
                ->select('visit_bookings.*');

            if ($request->filled('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            if ($request->filled('visit_type') && $request->visit_type !== 'all') {
                $query->where('visit_type', $request->visit_type);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('visit_date', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('visit_date', '<=', $request->date_to);
            }

            return DataTables::eloquent($query)
                ->editColumn('booking_code', fn ($b) => '<span class="font-mono text-xs font-medium text-[#09090B]">' . e($b->booking_code) . '</span>')
                ->addColumn('type_label', fn ($b) => $b->visit_type === 'studi_banding' ? 'Studi Banding' : 'Tamu Umum')
                ->addColumn('guest_info', function ($b) {
                    return '<div class="font-medium text-[#09090B]">' . e($b->institution_name) . '</div>'
                        . '<div class="text-xs text-[#71717A]">' . e($b->pic_name) . ' (' . e($b->participant_count) . ' org)</div>';
                })
                ->addColumn('topic_or_purpose', function ($b) {
                    if ($b->visit_type === 'studi_banding') {
                        return e($b->topic?->name ?? '—');
                    }

                    return '<span class="text-xs text-[#52525B]">' . e($b->target_person_or_unit ?? $b->purpose_notes ?? '—') . '</span>';
                })
                ->addColumn('schedule', function ($b) {
                    $date = $b->visit_date?->format('d/m/Y') ?? '—';
                    $session = $b->visitSession?->session_name ?? '—';

                    return '<div class="font-mono text-xs text-[#09090B]">' . $date . '</div>'
                        . '<div class="text-xs text-[#71717A]">' . e($session) . '</div>';
                })
                ->editColumn('status', function ($b) {
                    return match ($b->status) {
                        'approved' => '<span class="inline-flex items-center rounded px-2 py-0.5 text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Approved</span>',
                        'rejected' => '<span class="inline-flex items-center rounded px-2 py-0.5 text-[11px] font-medium bg-red-50 text-red-700 border border-red-200">Rejected</span>',
                        default => '<span class="inline-flex items-center rounded px-2 py-0.5 text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200">Pending</span>',
                    };
                })
                ->addColumn('action', function ($b) {
                    $url = route('admin.bookings.show', $b);

                    return '<a href="' . $url . '" class="inline-flex items-center rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-2.5 py-1 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA]">Detail &amp; Verifikasi</a>';
                })
                ->rawColumns(['booking_code', 'guest_info', 'topic_or_purpose', 'schedule', 'status', 'action'])
                ->make(true);
        }

        return view('admin.bookings.index');
    }

    public function show(VisitBooking $booking): View
    {
        $booking->load([
            'topic.locations',
            'visitSession',
            'verifier',
            'statusLogs' => fn ($q) => $q->with('changer')->orderByDesc('created_at'),
        ]);

        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Request $request, VisitBooking $booking): RedirectResponse
    {
        $notes = $request->input('notes_or_reason', 'Pengajuan disetujui oleh Admin Humas.');

        DB::transaction(function () use ($booking, $notes) {
            $locked = VisitBooking::where('id', $booking->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $locked->status;

            $locked->update([
                'status' => 'approved',
                'rejection_reason' => null,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);

            VisitStatusLog::create([
                'visit_booking_id' => $locked->id,
                'old_status' => $oldStatus,
                'new_status' => 'approved',
                'notes_or_reason' => $notes ?: 'Pengajuan disetujui oleh Admin Humas.',
                'changed_by' => Auth::id(),
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pengajuan kunjungan berhasil disetujui (Approved).');
    }

    public function reject(Request $request, VisitBooking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        DB::transaction(function () use ($booking, $validated) {
            $locked = VisitBooking::where('id', $booking->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $locked->status;

            $locked->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);

            VisitStatusLog::create([
                'visit_booking_id' => $locked->id,
                'old_status' => $oldStatus,
                'new_status' => 'rejected',
                'notes_or_reason' => $validated['rejection_reason'],
                'changed_by' => Auth::id(),
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pengajuan kunjungan telah ditolak (Rejected).');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $export = new VisitBookingsExport(
            status: $request->query('status', 'all'),
            visitType: $request->query('visit_type', 'all'),
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
        );

        return Excel::download($export, 'rekap-kunjungan-' . now()->format('Ymd-His') . '.xlsx');
    }
}
