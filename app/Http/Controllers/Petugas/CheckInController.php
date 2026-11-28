<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\VisitBooking;
use App\Models\VisitStatusLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckInController extends Controller
{
    public function index(Request $request): View
    {
        $date = trim((string) $request->query('date', ''));
        $checkStatus = $request->query('check_status', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = VisitBooking::with(['topic', 'visitSession'])
            ->where('status', 'approved');

        if ($date !== '') {
            $query->whereDate('visit_date', $date);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', '%' . $search . '%')
                    ->orWhere('institution_name', 'like', '%' . $search . '%')
                    ->orWhere('pic_name', 'like', '%' . $search . '%');
            });
        }

        if ($checkStatus === 'waiting') {
            $query->whereNull('checked_in_at');
        } elseif ($checkStatus === 'checked_in') {
            $query->whereNotNull('checked_in_at')->whereNull('checked_out_at');
        } elseif ($checkStatus === 'checked_out') {
            $query->whereNotNull('checked_out_at');
        }

        $bookings = $query->orderBy('visit_date')->orderBy('visit_session_id')->orderBy('id')->get();

        return view('petugas.check_in.index', compact('bookings', 'date', 'checkStatus', 'search'));
    }

    public function checkIn(Request $request, VisitBooking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'badge_code' => ['required', 'string', 'max:50'],
        ], [
            'badge_code.required' => 'Nomor kalung identitas tamu wajib diisi saat check-in.',
        ]);

        if ($booking->status !== 'approved') {
            return back()->with('error', 'Hanya kunjungan berstatus Approved yang dapat melakukan check-in.');
        }

        if ($booking->checked_in_at !== null) {
            return back()->with('error', 'Tamu ini sudah melakukan check-in sebelumnya.');
        }

        DB::transaction(function () use ($booking, $validated) {
            $booking->update([
                'badge_code' => strtoupper(trim($validated['badge_code'])),
                'checked_in_at' => now(),
            ]);

            VisitStatusLog::create([
                'visit_booking_id' => $booking->id,
                'old_status' => $booking->status,
                'new_status' => $booking->status,
                'notes_or_reason' => 'Tamu check-in di resepsionis dengan kalung identitas: ' . strtoupper(trim($validated['badge_code'])),
                'changed_by' => Auth::id(),
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Check-in berhasil dicatat untuk ' . $booking->booking_code . '.');
    }

    public function checkOut(VisitBooking $booking): RedirectResponse
    {
        if ($booking->checked_in_at === null) {
            return back()->with('error', 'Tamu belum melakukan check-in.');
        }

        if ($booking->checked_out_at !== null) {
            return back()->with('error', 'Tamu ini sudah melakukan check-out.');
        }

        DB::transaction(function () use ($booking) {
            $booking->update([
                'checked_out_at' => now(),
            ]);

            VisitStatusLog::create([
                'visit_booking_id' => $booking->id,
                'old_status' => $booking->status,
                'new_status' => $booking->status,
                'notes_or_reason' => 'Tamu check-out dan mengembalikan kalung identitas: ' . ($booking->badge_code ?? '-'),
                'changed_by' => Auth::id(),
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Check-out berhasil dicatat untuk ' . $booking->booking_code . '.');
    }
}
