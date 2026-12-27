@php
    $existingConditions = old('conditions');
    if ($existingConditions === null && isset($rule)) {
        $existingConditions = $rule->conditions->map(fn ($c) => [
            'fact_id' => $c->fact_id,
            'is_negated' => $c->is_negated ? '1' : '0',
        ])->values()->all();
    }
    if (empty($existingConditions)) {
        $existingConditions = [['fact_id' => '', 'is_negated' => '0']];
    }
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="code" class="block text-sm font-medium text-slate-700 mb-1">Kode Aturan</label>
        <input type="text" id="code" name="code" value="{{ old('code', $rule->code ?? '') }}" required
               placeholder="Contoh: R15"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
    </div>
    <div>
        <label for="hypothesis_id" class="block text-sm font-medium text-slate-700 mb-1">Hipotesis Hasil (THEN)</label>
        <select id="hypothesis_id" name="hypothesis_id" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            <option value="">-- Pilih Hipotesis --</option>
            @foreach($hypotheses as $hypothesis)
                <option value="{{ $hypothesis->id }}" @selected((string) old('hypothesis_id', $rule->hypothesis_id ?? '') === (string) $hypothesis->id)>
                    {{ $hypothesis->code }} - {{ $hypothesis->title }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div>
    <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Keterangan (Opsional)</label>
    <input type="text" id="description" name="description" value="{{ old('description', $rule->description ?? '') }}"
           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
</div>

<div class="border-t border-slate-200 pt-4">
    <div class="flex items-center justify-between mb-3">
        <div>
            <h3 class="text-sm font-semibold text-slate-800">Kondisi (IF ... AND ...)</h3>
            <p class="text-xs text-slate-500">Semua kondisi digabungkan dengan logika AND. Centang NOT untuk negasi.</p>
        </div>
        <button type="button" id="add-condition-btn"
                class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700 cursor-pointer">
            + Tambah Kondisi
        </button>
    </div>

    <div id="conditions-container" class="space-y-2.5">
        @foreach($existingConditions as $index => $cond)
            <div class="condition-row flex flex-col sm:flex-row sm:items-center gap-2.5 p-3 rounded-xl border border-slate-200 bg-slate-50">
                <select name="conditions[{{ $index }}][fact_id]" required
                        class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="">-- Pilih Fakta --</option>
                    @foreach($facts as $fact)
                        <option value="{{ $fact->id }}" @selected((string) ($cond['fact_id'] ?? '') === (string) $fact->id)>
                            {{ $fact->code }} - {{ $fact->name }}
                        </option>
                    @endforeach
                </select>

                <label class="inline-flex items-center gap-2 text-sm text-slate-700 px-2">
                    <input type="checkbox" name="conditions[{{ $index }}][is_negated]" value="1"
                           @checked(!empty($cond['is_negated']) && $cond['is_negated'] !== '0')
                           class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                    <span class="font-medium text-rose-700">NOT</span>
                </label>

                <button type="button" class="remove-condition-btn px-2.5 py-1.5 rounded-lg text-xs text-rose-600 hover:bg-rose-50 cursor-pointer">
                    Hapus
                </button>
            </div>
        @endforeach
    </div>
</div>

<div class="flex flex-wrap gap-6 pt-2">
    <label class="flex items-center gap-2 text-sm text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $rule->is_active ?? true))
               class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
        <span>Aturan Aktif</span>
    </label>

    <label class="flex items-center gap-2 text-sm text-amber-800">
        <input type="checkbox" name="needs_expert_validation" value="1" @checked(old('needs_expert_validation', $rule->needs_expert_validation ?? false))
               class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
        <span>Tandai perlu validasi pakar</span>
    </label>
</div>

<template id="condition-template">
    <div class="condition-row flex flex-col sm:flex-row sm:items-center gap-2.5 p-3 rounded-xl border border-slate-200 bg-slate-50">
        <select name="conditions[__INDEX__][fact_id]" required
                class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">-- Pilih Fakta --</option>
            @foreach($facts as $fact)
                <option value="{{ $fact->id }}">{{ $fact->code }} - {{ $fact->name }}</option>
            @endforeach
        </select>

        <label class="inline-flex items-center gap-2 text-sm text-slate-700 px-2">
            <input type="checkbox" name="conditions[__INDEX__][is_negated]" value="1"
                   class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
            <span class="font-medium text-rose-700">NOT</span>
        </label>

        <button type="button" class="remove-condition-btn px-2.5 py-1.5 rounded-lg text-xs text-rose-600 hover:bg-rose-50 cursor-pointer">
            Hapus
        </button>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('conditions-container');
    const addBtn = document.getElementById('add-condition-btn');
    const template = document.getElementById('condition-template');
    let nextIndex = container.querySelectorAll('.condition-row').length;

    addBtn.addEventListener('click', () => {
        const html = template.innerHTML.replace(/__INDEX__/g, nextIndex++);
        container.insertAdjacentHTML('beforeend', html);
    });

    container.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-condition-btn')) {
            if (container.querySelectorAll('.condition-row').length > 1) {
                e.target.closest('.condition-row').remove();
            }
        }
    });
});
</script>
