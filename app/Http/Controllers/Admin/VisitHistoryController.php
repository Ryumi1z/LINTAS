<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisitStatusLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class VisitHistoryController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = VisitStatusLog::with(['booking', 'changer'])
                ->select('visit_status_logs.*');

            if ($request->filled('status') && $request->status !== 'all') {
                $query->where('new_status', $request->status);
            }

            if ($request->filled('visit_type') && $request->visit_type !== 'all') {
                $query->whereHas('booking', fn ($q) => $q->where('visit_type', $request->visit_type));
            }

            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            return DataTables::eloquent($query)
                ->editColumn('created_at', fn ($log) => '<span class="font-mono text-xs text-[#52525B]">' . ($log->created_at?->format('d/m/Y H:i') ?? '—') . '</span>')
                ->addColumn('booking_code', fn ($log) => '<span class="font-mono text-xs font-medium text-[#09090B]">' . e($log->booking?->booking_code ?? '—') . '</span>')
                ->addColumn('institution', fn ($log) => e($log->booking?->institution_name ?? '—'))
                ->addColumn('status_change', function ($log) {
                    $old = $log->old_status ? strtoupper($log->old_status) . ' &rarr; ' : '';

                    return '<span class="font-mono text-xs text-[#09090B]">' . $old . strtoupper(e($log->new_status)) . '</span>';
                })
                ->editColumn('notes_or_reason', fn ($log) => '<span class="text-xs text-[#52525B]">' . e($log->notes_or_reason ?? '—') . '</span>')
                ->addColumn('actor', fn ($log) => e($log->changer?->name ?? 'Pemohon (Publik)'))
                ->rawColumns(['created_at', 'booking_code', 'status_change', 'notes_or_reason'])
                ->make(true);
        }

        return view('admin.history.index');
    }
}
