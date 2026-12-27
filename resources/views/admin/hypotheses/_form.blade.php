<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="code" class="block text-sm font-medium text-slate-700 mb-1">Kode Hipotesis</label>
        <input type="text" id="code" name="code" value="{{ old('code', $hypothesis->code ?? '') }}" required
               placeholder="Contoh: H13"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
    </div>
    <div>
        <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Judul Hipotesis</label>
        <input type="text" id="title" name="title" value="{{ old('title', $hypothesis->title ?? '') }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
    </div>
</div>

<div>
    <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Lengkap</label>
    <textarea id="description" name="description" rows="2" required
              class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">{{ old('description', $hypothesis->description ?? '') }}</textarea>
</div>

<label class="flex items-center gap-2 text-sm text-slate-700">
    <input type="checkbox" name="is_note" value="1" @checked(old('is_note', $hypothesis->is_note ?? false))
           class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
    <span>Hanya catatan/prioritas (tidak mengubah angka spesifikasi)</span>
</label>

<div class="border-t border-slate-200 pt-4 space-y-4">
    <h3 class="text-sm font-semibold text-slate-800">Tingkat &amp; Teks Spesifikasi (Isi 0 / kosong jika catatan)</h3>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div>
            <label for="processor_tier" class="block text-xs font-medium text-slate-600 mb-1">Level Prosesor (0-10)</label>
            <input type="number" id="processor_tier" name="processor_tier" value="{{ old('processor_tier', $hypothesis->processor_tier ?? 0) }}" min="0" max="10" required
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="sm:col-span-2">
            <label for="processor_spec" class="block text-xs font-medium text-slate-600 mb-1">Teks Prosesor</label>
            <input type="text" id="processor_spec" name="processor_spec" value="{{ old('processor_spec', $hypothesis->processor_spec ?? '') }}"
                   placeholder="Contoh: Minimal Core i5 / Ryzen 5"
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div>
            <label for="ram_gb" class="block text-xs font-medium text-slate-600 mb-1">Kapasitas RAM (GB)</label>
            <input type="number" id="ram_gb" name="ram_gb" value="{{ old('ram_gb', $hypothesis->ram_gb ?? 0) }}" min="0" required
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="sm:col-span-2">
            <label for="ram_spec" class="block text-xs font-medium text-slate-600 mb-1">Teks RAM</label>
            <input type="text" id="ram_spec" name="ram_spec" value="{{ old('ram_spec', $hypothesis->ram_spec ?? '') }}"
                   placeholder="Contoh: Minimal 16 GB"
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div>
            <label for="storage_gb" class="block text-xs font-medium text-slate-600 mb-1">Kapasitas SSD (GB)</label>
            <input type="number" id="storage_gb" name="storage_gb" value="{{ old('storage_gb', $hypothesis->storage_gb ?? 0) }}" min="0" required
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="sm:col-span-2">
            <label for="storage_spec" class="block text-xs font-medium text-slate-600 mb-1">Teks Penyimpanan</label>
            <input type="text" id="storage_spec" name="storage_spec" value="{{ old('storage_spec', $hypothesis->storage_spec ?? '') }}"
                   placeholder="Contoh: SSD minimal 512 GB"
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div>
            <label for="gpu_tier" class="block text-xs font-medium text-slate-600 mb-1">Level GPU (0-10)</label>
            <input type="number" id="gpu_tier" name="gpu_tier" value="{{ old('gpu_tier', $hypothesis->gpu_tier ?? 0) }}" min="0" max="10" required
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="sm:col-span-2">
            <label for="gpu_spec" class="block text-xs font-medium text-slate-600 mb-1">Teks GPU</label>
            <input type="text" id="gpu_spec" name="gpu_spec" value="{{ old('gpu_spec', $hypothesis->gpu_spec ?? '') }}"
                   placeholder="Contoh: GPU dedicated diperlukan"
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
    </div>
</div>
