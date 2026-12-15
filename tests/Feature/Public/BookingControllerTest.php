<?php

namespace Tests\Feature\Public;

use App\Models\VisitBooking;
use App\Models\VisitSession;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BookingControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_availability_separates_partial_full_rejected_and_inactive_bookings(): void
    {
        $this->travelTo(Carbon::parse('2026-12-01 09:00:00'));

        $morningSession = VisitSession::create([
            'session_name' => 'Sesi Pagi',
            'start_time' => '08:30',
            'end_time' => '11:30',
            'max_quota' => 2,
            'is_active' => true,
        ]);
        $afternoonSession = VisitSession::create([
            'session_name' => 'Sesi Siang',
            'start_time' => '13:00',
            'end_time' => '15:00',
            'max_quota' => 1,
            'is_active' => true,
        ]);
        $inactiveSession = VisitSession::create([
            'session_name' => 'Sesi Nonaktif',
            'start_time' => '15:30',
            'end_time' => '16:30',
            'max_quota' => 10,
            'is_active' => false,
        ]);

        $partialDate = '2026-12-10';
        $fullDate = '2026-12-11';

        $this->createBooking($morningSession, $partialDate, 'pending', 'LNT-PARTIAL-001');
        $this->createBooking($inactiveSession, $partialDate, 'pending', 'LNT-INACTIVE-001');
        $this->createBooking($morningSession, $fullDate, 'pending', 'LNT-FULL-001');
        $this->createBooking($morningSession, $fullDate, 'approved', 'LNT-FULL-002');
        $this->createBooking($afternoonSession, $fullDate, 'pending', 'LNT-FULL-003');
        $this->createBooking($morningSession, '2026-12-12', 'rejected', 'LNT-REJECTED-001');

        $response = $this->get('/ajukan');

        $response->assertOk()
            ->assertViewIs('public.booking');
        $this->assertSame(3, $response['totalDailyQuota']);
        $this->assertSame([$partialDate], $response['partialBookedDates']);
        $this->assertSame([$fullDate], $response['fullBookedDates']);
        $this->assertSame([
            $partialDate => [$morningSession->id => 1],
            $fullDate => [
                $morningSession->id => 2,
                $afternoonSession->id => 1,
            ],
        ], $response['bookedCountsByDateSession']);
    }

    public function test_tamu_umum_accepts_valid_category_and_rejects_mismatched_category(): void
    {
        $this->travelTo(Carbon::parse('2026-12-01 09:00:00'));

        $session = VisitSession::create([
            'session_name' => 'Sesi Pagi',
            'start_time' => '08:30',
            'end_time' => '11:30',
            'max_quota' => 2,
            'is_active' => true,
        ]);

        $invalidResponse = $this->post('/ajukan', [
            'visit_type' => 'tamu_umum',
            'institution_name' => 'SMKN 1 Bogor',
            'institution_category' => 'Sekolah (SD / SMP / SMA / SMK)',
            'pic_name' => 'Budi',
            'pic_phone' => '08123456789',
            'participant_count' => 1,
            'visit_date' => '2026-12-02',
            'visit_session_id' => $session->id,
        ]);

        $invalidResponse->assertSessionHasErrors(['institution_category']);

        $validResponse = $this->post('/ajukan', [
            'visit_type' => 'tamu_umum',
            'institution_name' => 'Orang Tua Siswa',
            'institution_category' => 'Orang Tua / Wali Murid',
            'pic_name' => 'Siti',
            'pic_phone' => '08123456780',
            'participant_count' => 1,
            'visit_date' => '2026-12-02',
            'visit_session_id' => $session->id,
        ]);

        $validResponse->assertRedirect();
        $this->assertDatabaseHas('visit_bookings', [
            'visit_type' => 'tamu_umum',
            'institution_category' => 'Orang Tua / Wali Murid',
        ]);
    }

    private function createBooking(
        VisitSession $session,
        string $visitDate,
        string $status,
        string $bookingCode,
    ): VisitBooking {
        return VisitBooking::create([
            'booking_code' => $bookingCode,
            'visit_type' => 'tamu_umum',
            'institution_name' => 'Instansi Uji',
            'institution_category' => 'Sekolah',
            'pic_name' => 'PIC Uji',
            'pic_phone' => '08123456789',
            'visit_session_id' => $session->id,
            'visit_date' => $visitDate,
            'status' => $status,
        ]);
    }
}
