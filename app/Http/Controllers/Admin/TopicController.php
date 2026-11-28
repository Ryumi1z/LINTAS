<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Topic;
use App\Models\TopicLocationRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TopicController extends Controller
{
    public function index(): View
    {
        $topics = Topic::with(['locations'])->orderBy('name')->get();

        return view('admin.topics.index', compact('topics'));
    }

    public function create(): View
    {
        $locations = Location::orderBy('name')->get();

        return view('admin.topics.create', compact('locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTopic($request);

        DB::transaction(function () use ($validated, $request) {
            $topic = Topic::create([
                'name' => $validated['name'],
                'category' => $validated['category'],
                'estimated_minutes' => $validated['estimated_minutes'],
                'description' => $validated['description'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncRoutes($topic, $validated['routes'] ?? []);
        });

        return redirect()
            ->route('admin.topics.index')
            ->with('success', 'Topik dan rute lokasi berhasil ditambahkan.');
    }

    public function edit(Topic $topic): View
    {
        $topic->load('routes');
        $locations = Location::orderBy('name')->get();

        return view('admin.topics.edit', compact('topic', 'locations'));
    }

    public function update(Request $request, Topic $topic): RedirectResponse
    {
        $validated = $this->validateTopic($request);

        DB::transaction(function () use ($topic, $validated, $request) {
            $topic->update([
                'name' => $validated['name'],
                'category' => $validated['category'],
                'estimated_minutes' => $validated['estimated_minutes'],
                'description' => $validated['description'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            $topic->routes()->delete();
            $this->syncRoutes($topic, $validated['routes'] ?? []);
        });

        return redirect()
            ->route('admin.topics.index')
            ->with('success', 'Topik dan rute lokasi berhasil diperbarui.');
    }

    public function destroy(Topic $topic): RedirectResponse
    {
        if ($topic->bookings()->exists()) {
            return back()->with('error', 'Topik tidak dapat dihapus karena sudah memiliki data pengajuan kunjungan.');
        }

        $topic->delete();

        return redirect()
            ->route('admin.topics.index')
            ->with('success', 'Topik kunjungan berhasil dihapus.');
    }

    private function validateTopic(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'estimated_minutes' => ['required', 'integer', 'min:15'],
            'description' => ['nullable', 'string'],
            'routes' => ['nullable', 'array'],
            'routes.*.location_id' => ['required_with:routes', 'exists:locations,id'],
            'routes.*.step_order' => ['required_with:routes', 'integer', 'min:1', 'distinct'],
        ], [
            'routes.*.step_order.distinct' => 'Nomor urutan rute (step_order) tidak boleh duplikat.',
        ]);
    }

    private function syncRoutes(Topic $topic, array $routes): void
    {
        $sorted = collect($routes)
            ->filter(fn ($item) => ! empty($item['location_id']) && ! empty($item['step_order']))
            ->sortBy('step_order')
            ->values();

        foreach ($sorted as $route) {
            TopicLocationRoute::create([
                'topic_id' => $topic->id,
                'location_id' => $route['location_id'],
                'step_order' => (int) $route['step_order'],
            ]);
        }
    }
}
