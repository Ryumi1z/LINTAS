<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BlockedDate;
use App\Models\Topic;
use App\Models\VisitBooking;
use App\Models\VisitSession;
use App\Models\VisitStatusLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(): View
    {
        $topics = Topic::with('locations')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $sessions = VisitSession::where('is_active', true)
            ->orderBy('start_time')
            ->get();

        $todayDate = now()->toDateString();
        $minStudiBandingDate = now()->addDays(3)->toDateString();
        $totalDailyQuota = (int) $sessions->sum('max_quota');
        $blockedDates = BlockedDate::query()
            ->orderBy('blocked_date')
            ->get(['blocked_date'])
            ->map(fn (BlockedDate $blockedDate): string => $blockedDate->blocked_date->toDateString())
            ->all();
        $bookingCounts = VisitBooking::query()
            ->selectRaw('visit_date, visit_session_id, COUNT(*) as booking_count')
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('visit_date', '>=', $todayDate)
            ->whereIn('visit_session_id', $sessions->modelKeys())
            ->groupBy('visit_date', 'visit_session_id')
            ->orderBy('visit_date')
            ->orderBy('visit_session_id')
            ->get()
            ->groupBy(fn (VisitBooking $visitBooking): string => $visitBooking->visit_date->toDateString());
        $bookedCountsByDateSession = $bookingCounts
            ->map(fn ($counts): array => $counts
                ->mapWithKeys(fn (VisitBooking $visitBooking): array => [
                    (string) $visitBooking->visit_session_id => (int) $visitBooking->booking_count,
                ])
                ->all())
            ->all();
        $dailyBookingTotals = $bookingCounts
            ->map(fn ($counts): int => (int) $counts->sum('booking_count'));
        $partialBookedDates = $dailyBookingTotals
            ->filter(fn (int $count): bool => $count >= 1 && $count < $totalDailyQuota)
            ->keys()
            ->values()
            ->all();
        $fullBookedDates = $dailyBookingTotals
            ->filter(fn (int $count): bool => $count >= $totalDailyQuota)
            ->keys()
            ->values()
            ->all();

        $institutionCategories = $this->institutionCategoriesByType();

        return view('public.booking', compact(
            'topics',
            'sessions',
            'minStudiBandingDate',
            'todayDate',
            'totalDailyQuota',
            'blockedDates',
            'partialBookedDates',
            'fullBookedDates',
            'bookedCountsByDateSession',
            'institutionCategories',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $visitType = $request->input('visit_type', 'studi_banding');
        $categoriesByType = $this->institutionCategoriesByType();
        $allowedCategories = $categoriesByType[$visitType] ?? [];

        $rules = [
            'visit_type' => ['required', Rule::in(['studi_banding', 'tamu_umum'])],
            'institution_name' => ['required', 'string', 'max:255'],
            'institution_category' => ['required', 'string', 'max:100', Rule::in($allowedCategories)],
            'pic_name' => ['required', 'string', 'max:255'],
            'pic_phone' => ['required', 'string', 'max:30'],
            'participant_count' => ['required', 'integer', 'min:1'],
            'visit_session_id' => ['required', 'exists:visit_sessions,id'],
        ];

        if ($visitType === 'studi_banding') {
            $minDate = now()->addDays(3)->toDateString();
            $rules['topic_id'] = ['required', 'exists:topics,id'];
            $rules['visit_date'] = ['required', 'date', 'after_or_equal:'.$minDate];
            $rules['proposal_pdf'] = ['required', 'file', 'mimes:pdf', 'max:2048'];
        } else {
            $rules['topic_id'] = ['nullable', 'exists:topics,id'];
            $rules['target_person_or_unit'] = ['nullable', 'string', 'max:255'];
            $rules['purpose_notes'] = ['nullable', 'string'];
            $rules['visit_date'] = ['required', 'date', 'after_or_equal:today'];
            $rules['proposal_pdf'] = ['nullable', 'file', 'mimes:pdf', 'max:2048'];
        }

        $validated = $request->validate($rules, [
            'institution_category.in' => 'Kategori tamu yang dipilih tidak sesuai dengan jenis kunjungan.',
            'visit_date.after_or_equal' => $visitType === 'studi_banding'
                ? 'Pengajuan studi banding wajib dilakukan minimal H-3 sebelum tanggal kunjungan.'
                : 'Tanggal kunjungan tidak boleh di masa lalu.',
            'proposal_pdf.required' => 'Surat permohonan PDF wajib diunggah untuk pengajuan studi banding.',
            'proposal_pdf.mimes' => 'File surat permohonan harus berformat PDF.',
            'proposal_pdf.max' => 'Ukuran file PDF maksimal 2 MB.',
        ]);

        // Validasi tanggal blokir
        $blocked = BlockedDate::whereDate('blocked_date', $validated['visit_date'])->first();
        if ($blocked) {
            throw ValidationException::withMessages([
                'visit_date' => 'Tanggal '.$blocked->blocked_date->format('d/m/Y').' tidak tersedia: '.$blocked->reason,
            ]);
        }

        $proposalPath = null;
        if ($request->hasFile('proposal_pdf')) {
            $proposalPath = $request->file('proposal_pdf')->store('proposals', 'public');
        }

        $booking = DB::transaction(function () use ($validated, $visitType, $proposalPath) {
            $session = VisitSession::where('id', $validated['visit_session_id'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (! $session) {
                throw ValidationException::withMessages([
                    'visit_session_id' => 'Sesi kunjungan yang dipilih tidak aktif.',
                ]);
            }

            $bookedCount = VisitBooking::whereDate('visit_date', $validated['visit_date'])
                ->where('visit_session_id', $session->id)
                ->whereIn('status', ['pending', 'approved'])
                ->lockForUpdate()
                ->count();

            if ($bookedCount >= $session->max_quota) {
                throw ValidationException::withMessages([
                    'visit_session_id' => 'Kuota untuk sesi '.$session->session_name.' pada tanggal tersebut sudah penuh.',
                ]);
            }

            $bookingCode = $this->generateBookingCode();

            $booking = VisitBooking::create([
                'booking_code' => $bookingCode,
                'visit_type' => $visitType,
                'institution_name' => $validated['institution_name'],
                'institution_category' => $validated['institution_category'],
                'pic_name' => $validated['pic_name'],
                'pic_phone' => $validated['pic_phone'],
                'participant_count' => $validated['participant_count'],
                'topic_id' => $visitType === 'studi_banding' ? $validated['topic_id'] : null,
                'target_person_or_unit' => $visitType === 'tamu_umum' ? ($validated['target_person_or_unit'] ?? null) : null,
                'purpose_notes' => $visitType === 'tamu_umum' ? ($validated['purpose_notes'] ?? null) : null,
                'visit_session_id' => $session->id,
                'visit_date' => $validated['visit_date'],
                'proposal_pdf_path' => $proposalPath,
                'status' => 'pending',
            ]);

            VisitStatusLog::create([
                'visit_booking_id' => $booking->id,
                'old_status' => null,
                'new_status' => 'pending',
                'notes_or_reason' => 'Pengajuan kunjungan berhasil dikirim oleh pemohon.',
                'changed_by' => null,
                'created_at' => now(),
            ]);

            return $booking;
        });

        return redirect()
            ->route('public.track', ['code' => $booking->booking_code])
            ->with('booking_created', true);
    }

    public function track(Request $request): View
    {
        $code = trim((string) $request->query('code', ''));
        $booking = null;

        if ($code !== '') {
            $booking = VisitBooking::with([
                'topic.locations',
                'visitSession',
                'statusLogs' => fn ($q) => $q->orderBy('created_at', 'desc'),
            ])->where('booking_code', $code)->first();
        }

        return view('public.track', compact('code', 'booking'));
    }

    public function downloadProof(string $booking_code): Response
    {
        $booking = VisitBooking::with(['topic.locations', 'visitSession', 'verifier'])
            ->where('booking_code', $booking_code)
            ->firstOrFail();

        if ($booking->status !== 'approved') {
            abort(403, 'Bukti booking resmi hanya tersedia untuk pengajuan yang berstatus Approved.');
        }

        $pdf = Pdf::loadView('pdf.booking-proof', compact('booking'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Bukti-Booking-'.$booking->booking_code.'.pdf');
    }

    private function generateBookingCode(): string
    {
        $prefix = 'LNT-'.now()->format('Ymd').'-';
        $latest = VisitBooking::where('booking_code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('booking_code');

        $nextNumber = 1;
        if ($latest) {
            $lastSeq = (int) substr($latest, -3);
            $nextNumber = $lastSeq + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Daftar kategori tamu yang diizinkan per jenis kunjungan.
     *
     * @return array<string, list<string>>
     */
    private function institutionCategoriesByType(): array
    {
        return [
            'studi_banding' => [
                'Sekolah (SD / SMP / SMA / SMK)',
                'Perguruan Tinggi / Universitas',
                'Instansi Pemerintah / Dinas',
                'Perusahaan / Industri',
            ],
            'tamu_umum' => [
                'Orang Tua / Wali Murid',
                'Alumni',
                'Perusahaan / Industri',
                'Instansi Pemerintah / Dinas',
                'Tamu Umum / Lainnya',
            ],
        ];
    }
}
