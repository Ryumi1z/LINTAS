<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlockedDate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlockedDateController extends Controller
{
    public function index(): View
    {
        $blockedDates = BlockedDate::with('creator')
            ->orderBy('blocked_date', 'desc')
            ->get();

        return view('admin.blocked_dates.index', compact('blockedDates'));
    }

    public function create(): View
    {
        return view('admin.blocked_dates.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'blocked_date' => ['required', 'date', 'unique:blocked_dates,blocked_date'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        BlockedDate::create([
            'blocked_date' => $validated['blocked_date'],
            'reason' => $validated['reason'],
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.blocked-dates.index')
            ->with('success', 'Tanggal blokir berhasil ditambahkan.');
    }

    public function edit(BlockedDate $blockedDate): View
    {
        return view('admin.blocked_dates.edit', compact('blockedDate'));
    }

    public function update(Request $request, BlockedDate $blockedDate): RedirectResponse
    {
        $validated = $request->validate([
            'blocked_date' => [
                'required',
                'date',
                Rule::unique('blocked_dates', 'blocked_date')->ignore($blockedDate->id),
            ],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $blockedDate->update([
            'blocked_date' => $validated['blocked_date'],
            'reason' => $validated['reason'],
        ]);

        return redirect()
            ->route('admin.blocked-dates.index')
            ->with('success', 'Tanggal blokir berhasil diperbarui.');
    }

    public function destroy(BlockedDate $blockedDate): RedirectResponse
    {
        $blockedDate->delete();

        return redirect()
            ->route('admin.blocked-dates.index')
            ->with('success', 'Tanggal blokir berhasil dihapus.');
    }
}
