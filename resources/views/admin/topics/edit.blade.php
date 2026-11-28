@extends('layouts.app')

@section('title', 'Edit Topik & Rute')
@section('breadcrumb', 'Master Data / Topik & Rute Kunjungan / Edit')
@section('page_title', 'Edit Topik & Rute Kunjungan')

@section('content')
    <div class="max-w-3xl bg-[#FFFFFF] border border-[#E4E4E7] rounded-md p-6">
        <form method="POST" action="{{ route('admin.topics.update', $topic) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Nama Topik <span class="text-red-600">*</span>
                    </label>
                    <input id="name" name="name" type="text" value="{{ old('name', $topic->name) }}" required
                           class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
                </div>

                <div>
                    <label for="category" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Kategori <span class="text-red-600">*</span>
                    </label>
                    <input id="category" name="category" type="text" value="{{ old('category', $topic->category) }}" required
                           class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                <div>
                    <label for="estimated_minutes" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                        Estimasi Durasi (Menit) <span class="text-red-600">*</span>
                    </label>
                    <input id="estimated_minutes" name="estimated_minutes" type="number" min="15"
                           value="{{ old('estimated_minutes', $topic->estimated_minutes) }}" required
                           class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm font-mono text-[#09090B] focus:border-[#09090B] focus:outline-none">
                </div>

                <div class="flex items-center gap-2 pb-2">
                    <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $topic->is_active) ? 'checked' : '' }}
                           class="h-4 w-4 rounded border-[#E4E4E7] text-[#09090B] focus:ring-0">
                    <label for="is_active" class="text-sm text-[#09090B]">Topik aktif</label>
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-medium uppercase tracking-wider text-[#52525B] mb-1.5">
                    Deskripsi
                </label>
                <textarea id="description" name="description" rows="2"
                          class="w-full rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">{{ old('description', $topic->description) }}</textarea>
            </div>

            {{-- Rute Lokasi Terurut --}}
            <div class="pt-4 border-t border-[#E4E4E7]">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-xs font-medium uppercase tracking-wider text-[#09090B]">Urutan Rute Lokasi</h3>
                        <p class="text-xs text-[#71717A] mt-0.5">Tentukan urutan lokasi yang akan dikunjungi tamu untuk topik ini.</p>
                    </div>
                    <button type="button" id="add-route-btn"
                            class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-1.5 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA] cursor-pointer">
                        + Tambah Titik Rute
                    </button>
                </div>

                <div id="route-rows" class="space-y-2.5">
                    @php
                        $existingRoutes = $topic->routes->map(fn($r) => ['step_order' => $r->step_order, 'location_id' => $r->location_id])->toArray();
                        $oldRoutes = old('routes', $existingRoutes);
                    @endphp
                    @foreach ($oldRoutes as $idx => $route)
                        <div class="route-row flex items-center gap-3">
                            <input type="number" min="1" name="routes[{{ $idx }}][step_order]"
                                   value="{{ $route['step_order'] ?? ($idx + 1) }}" placeholder="Urutan"
                                   class="w-24 rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm font-mono text-[#09090B] focus:border-[#09090B] focus:outline-none">
                            <select name="routes[{{ $idx }}][location_id]"
                                    class="flex-1 rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
                                <option value="">— Pilih Lokasi —</option>
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ ($route['location_id'] ?? '') == $loc->id ? 'selected' : '' }}>
                                        {{ $loc->name }} {{ $loc->area_or_building ? '(' . $loc->area_or_building . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" onclick="this.closest('.route-row').remove()"
                                    class="rounded-md border border-red-200 bg-[#FFFFFF] px-2.5 py-2 text-xs text-red-700 hover:bg-red-50 cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 border-t border-[#E4E4E7] flex items-center gap-3">
                <button type="submit"
                        class="rounded-md bg-[#09090B] px-4 py-2 text-xs font-medium text-[#FFFFFF] hover:bg-[#27272A] cursor-pointer">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.topics.index') }}"
                   class="rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-4 py-2 text-xs font-medium text-[#09090B] hover:bg-[#FAFAFA]">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            let routeIndex = {{ count($oldRoutes) }};
            const container = document.getElementById('route-rows');
            const addBtn = document.getElementById('add-route-btn');
            const optionsHtml = `@foreach ($locations as $loc)<option value="{{ $loc->id }}">{{ $loc->name }} {{ $loc->area_or_building ? '(' . $loc->area_or_building . ')' : '' }}</option>@endforeach`;

            addBtn.addEventListener('click', function () {
                const nextOrder = container.querySelectorAll('.route-row').length + 1;
                const row = document.createElement('div');
                row.className = 'route-row flex items-center gap-3';
                row.innerHTML = `
                    <input type="number" min="1" name="routes[${routeIndex}][step_order]" value="${nextOrder}" placeholder="Urutan"
                           class="w-24 rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm font-mono text-[#09090B] focus:border-[#09090B] focus:outline-none">
                    <select name="routes[${routeIndex}][location_id]"
                            class="flex-1 rounded-md border border-[#E4E4E7] bg-[#FFFFFF] px-3 py-2 text-sm text-[#09090B] focus:border-[#09090B] focus:outline-none">
                        <option value="">— Pilih Lokasi —</option>
                        ${optionsHtml}
                    </select>
                    <button type="button" onclick="this.closest('.route-row').remove()"
                            class="rounded-md border border-red-200 bg-[#FFFFFF] px-2.5 py-2 text-xs text-red-700 hover:bg-red-50 cursor-pointer">
                        Hapus
                    </button>
                `;
                container.appendChild(row);
                routeIndex++;
            });
        })();
    </script>
@endsection
