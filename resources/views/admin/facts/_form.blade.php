<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="code" class="block text-sm font-medium text-slate-700 mb-1">Kode Fakta</label>
        <input type="text" id="code" name="code" value="{{ old('code', $fact->code ?? '') }}" required
               placeholder="Contoh: F12"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
    </div>
    <div>
        <label for="category" class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
        <select id="category" name="category" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            <option value="usage" @selected(old('category', $fact->category ?? '') === 'usage')>Tujuan Penggunaan</option>
            <option value="condition" @selected(old('category', $fact->category ?? '') === 'condition')>Kondisi Tambahan</option>
            <option value="budget" @selected(old('category', $fact->category ?? '') === 'budget')>Anggaran</option>
        </select>
    </div>
</div>

<div>
    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Fakta</label>
    <input type="text" id="name" name="name" value="{{ old('name', $fact->name ?? '') }}" required
           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
</div>

<div>
    <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi (Opsional)</label>
    <textarea id="description" name="description" rows="2"
              class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">{{ old('description', $fact->description ?? '') }}</textarea>
</div>

<div class="max-w-xs">
    <label for="sort_order" class="block text-sm font-medium text-slate-700 mb-1">Urutan Tampil</label>
    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $fact->sort_order ?? 0) }}" min="0" required
           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
</div>
