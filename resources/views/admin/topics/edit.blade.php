@extends('layouts.app')

@section('title', 'Edit Topik & Rute')
@section('breadcrumb', 'Master Data / Topik & Rute Kunjungan / Edit')
@section('page_title', 'Edit Topik & Rute Kunjungan')

@section('content')
    @php
        $inputCls = 'w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/10 outline-none transition';
        $labelCls = 'block text-xs font-semibold uppercase tracking-wider text-[#475569] mb-1.5';
    @endphp

    <div class="max-w-3xl bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('admin.topics.update', $topic) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="{{ $labelCls }}">
                        Nama Topik <span class="text-red-500">*</span>
                    </label>
                    <input id="name" name="name" type="text" value="{{ old('name', $topic->name) }}" required
                           class="{{ $inputCls }}">
                </div>

                <div>
                    <label for="category" class="{{ $labelCls }}">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <input id="category" name="category" type="text" value="{{ old('category', $topic->category) }}" required
                           class="{{ $inputCls }}">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                <div>
                    <label for="estimated_minutes" class="{{ $labelCls }}">
                        Estimasi Durasi (Menit) <span class="text-red-500">*</span>
                    </label>
                    <input id="estimated_minutes" name="estimated_minutes" type="number" min="15"
                           value="{{ old('estimated_minutes', $topic->estimated_minutes) }}" required
                           class="{{ $inputCls }} font-mono">
                </div>

                <div class="flex items-center gap-2.5 pb-2.5">
                    <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $topic->is_active) ? 'checked' : '' }}
                           class="h-4 w-4 rounded border-[#CBD5E1] text-[#059669] focus:ring-[#059669]">
                    <label for="is_active" class="text-sm font-medium text-[#0F172A]">Topik aktif</label>
                </div>
            </div>

            <div>
                <label for="description" class="{{ $labelCls }}">Deskripsi</label>
                <textarea id="description" name="description" rows="2" class="{{ $inputCls }}">{{ old('description', $topic->description) }}</textarea>
            </div>

            {{-- Rute Lokasi Terurut --}}
            <div class="pt-5 border-t border-[#E2E8F0]">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#0F172A]">Urutan Rute Lokasi</h3>
                        <p class="text-xs text-[#64748B] mt-0.5">Tentukan urutan lokasi yang akan dikunjungi tamu untuk topik ini.</p>
                    </div>
                    <button type="button" id="add-route-btn"
                            class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-1.5 text-xs font-semibold text-[#0F172A] hover:bg-[#F1F5F9] cursor-pointer transition-colors">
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
                                   class="w-24 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-sm font-mono text-[#0F172A] focus:border-[#059669] outline-none">
                            <select name="routes[{{ $idx }}][location_id]"
                                    class="flex-1 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-sm text-[#0F172A] focus:border-[#059669] outline-none">
                                <option value="">— Pilih Lokasi —</option>
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ ($route['location_id'] ?? '') == $loc->id ? 'selected' : '' }}>
                                        {{ $loc->name }} {{ $loc->area_or_building ? '(' . $loc->area_or_building . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" onclick="this.closest('.route-row').remove()"
                                    class="rounded-xl border border-[#FECACA] bg-[#FEF2F2] px-3 py-2 text-xs font-medium text-[#991B1B] hover:bg-[#FEE2E2] cursor-pointer transition-colors">
                                Hapus
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-5 border-t border-[#E2E8F0] flex items-center gap-3">
                <button type="submit"
                        class="rounded-xl bg-[#059669] hover:bg-[#047857] px-5 py-2.5 text-xs font-semibold text-white cursor-pointer transition-colors">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.topics.index') }}"
                   class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-2.5 text-xs font-medium text-[#475569] hover:bg-[#F8FAFC] transition-colors">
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
                           class="w-24 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-sm font-mono text-[#0F172A] focus:border-[#059669] outline-none">
                    <select name="routes[${routeIndex}][location_id]"
                            class="flex-1 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-sm text-[#0F172A] focus:border-[#059669] outline-none">
                        <option value="">— Pilih Lokasi —</option>
                        ${optionsHtml}
                    </select>
                    <button type="button" onclick="this.closest('.route-row').remove()"
                            class="rounded-xl border border-[#FECACA] bg-[#FEF2F2] px-3 py-2 text-xs font-medium text-[#991B1B] hover:bg-[#FEE2E2] cursor-pointer transition-colors">
                        Hapus
                    </button>
                `;
                container.appendChild(row);
                routeIndex++;
            });
        })();
    </script>
@endsection
