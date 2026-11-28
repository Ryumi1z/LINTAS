<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisitSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitSessionController extends Controller
{
    public function index(): View
    {
        $sessions = VisitSession::orderBy('start_time')->get();

        return view('admin.visit_sessions.index', compact('sessions'));
    }

    public function create(): View
    {
        return view('admin.visit_sessions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'session_name' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'max_quota' => ['required', 'integer', 'min:1'],
        ]);

        VisitSession::create([
            'session_name' => $validated['session_name'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'max_quota' => $validated['max_quota'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.visit-sessions.index')
            ->with('success', 'Sesi kunjungan berhasil ditambahkan.');
    }

    public function edit(VisitSession $visitSession): View
    {
        return view('admin.visit_sessions.edit', compact('visitSession'));
    }

    public function update(Request $request, VisitSession $visitSession): RedirectResponse
    {
        $validated = $request->validate([
            'session_name' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'max_quota' => ['required', 'integer', 'min:1'],
        ]);

        $visitSession->update([
            'session_name' => $validated['session_name'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'max_quota' => $validated['max_quota'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.visit-sessions.index')
            ->with('success', 'Sesi kunjungan berhasil diperbarui.');
    }

    public function destroy(VisitSession $visitSession): RedirectResponse
    {
        if ($visitSession->bookings()->exists()) {
            return back()->with('error', 'Sesi tidak dapat dihapus karena sudah memiliki data pengajuan kunjungan.');
        }

        $visitSession->delete();

        return redirect()
            ->route('admin.visit-sessions.index')
            ->with('success', 'Sesi kunjungan berhasil dihapus.');
    }
}
