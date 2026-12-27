@extends('layouts.app')

@section('title', 'Konsultasi Spesifikasi Laptop')

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 py-10 sm:py-12">
    <div class="mb-8 space-y-2">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-violet-500/15 text-violet-300 border border-violet-500/30">
            Langkah Konsultasi
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Konsultasi Kebutuhan Laptop</h1>
        <p class="text-sm sm:text-base text-slate-300">
            Pilih kondisi yang paling sesuai dengan kebutuhan Anda di bawah ini.
        </p>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('consultation.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="rounded-2xl border border-white/10 bg-white/[0.03] backdrop-blur-md p-6">
            <label for="user_name" class="block text-sm font-semibold text-white mb-2">
                Nama Anda <span class="font-normal text-slate-400">(opsional)</span>
            </label>
            <input type="text" id="user_name" name="user_name" value="{{ old('user_name') }}"
                   placeholder="Contoh: Budi Santoso"
                   class="w-full sm:max-w-md rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30 outline-none">
        </div>

        {{-- Tujuan Penggunaan --}}
        <div class="rounded-2xl border border-white/10 bg-white/[0.03] backdrop-blur-md p-6">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-white">1. Tujuan Penggunaan</h2>
                <p class="text-xs text-slate-400 mt-0.5">Anda boleh memilih lebih dari satu aktivitas.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($usageFacts as $fact)
                    @php
                        $label = ucfirst(preg_replace('/^Tujuan:\s*/i', '', $fact->name));
                    @endphp
                    <label class="flex items-start gap-3 p-4 rounded-xl border border-white/10 bg-white/[0.02] hover:border-violet-500/50 hover:bg-violet-500/10 has-[:checked]:border-violet-500 has-[:checked]:bg-violet-500/15 cursor-pointer transition">
                        <input type="checkbox"
                               name="facts[]"
                               value="{{ $fact->id }}"
                               data-fact-code="{{ $fact->code }}"
                               {{ in_array($fact->id, old('facts', [])) ? 'checked' : '' }}
                               class="mt-0.5 h-4 w-4 rounded border-white/25 bg-white/10 text-violet-500 focus:ring-violet-500 fact-checkbox">
                        <span class="text-sm text-slate-100 font-medium">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Kondisi Tambahan --}}
        <div class="rounded-2xl border border-white/10 bg-white/[0.03] backdrop-blur-md p-6">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-white">2. Kondisi Penggunaan &amp; Penyimpanan</h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    Jika Anda memilih perkuliahan umum atau pekerjaan kantoran, pilihan beban aplikasi ringan akan tercentang otomatis namun tetap dapat Anda batalkan.
                </p>
            </div>
            <div class="space-y-3">
                @foreach($conditionFacts as $fact)
                    <label class="flex items-start gap-3 p-4 rounded-xl border border-white/10 bg-white/[0.02] hover:border-violet-500/50 hover:bg-violet-500/10 has-[:checked]:border-violet-500 has-[:checked]:bg-violet-500/15 cursor-pointer transition">
                        <input type="checkbox"
                               name="facts[]"
                               value="{{ $fact->id }}"
                               data-fact-code="{{ $fact->code }}"
                               {{ in_array($fact->id, old('facts', [])) ? 'checked' : '' }}
                               class="mt-0.5 h-4 w-4 rounded border-white/25 bg-white/10 text-violet-500 focus:ring-violet-500 fact-checkbox">
                        <span class="text-sm text-slate-100 font-medium">{{ $fact->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Anggaran --}}
        <div class="rounded-2xl border border-white/10 bg-white/[0.03] backdrop-blur-md p-6">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-white">3. Kondisi Anggaran</h2>
                <p class="text-xs text-slate-400 mt-0.5">Pilih kondisi anggaran yang paling sesuai.</p>
            </div>
            <div class="space-y-3">
                <label class="flex items-start gap-3 p-4 rounded-xl border border-white/10 bg-white/[0.02] hover:border-violet-500/50 hover:bg-violet-500/10 has-[:checked]:border-violet-500 has-[:checked]:bg-violet-500/15 cursor-pointer transition">
                    <input type="radio"
                           name="budget_fact_id"
                           value=""
                           {{ old('budget_fact_id', '') === '' ? 'checked' : '' }}
                           class="mt-0.5 h-4 w-4 border-white/25 bg-white/10 text-violet-500 focus:ring-violet-500">
                    <span class="text-sm text-slate-100 font-medium">Tidak keduanya (anggaran fleksibel / tidak ditentukan)</span>
                </label>

                @foreach($budgetFacts as $fact)
                    <label class="flex items-start gap-3 p-4 rounded-xl border border-white/10 bg-white/[0.02] hover:border-violet-500/50 hover:bg-violet-500/10 has-[:checked]:border-violet-500 has-[:checked]:bg-violet-500/15 cursor-pointer transition">
                        <input type="radio"
                               name="budget_fact_id"
                               value="{{ $fact->id }}"
                               {{ (string) old('budget_fact_id') === (string) $fact->id ? 'checked' : '' }}
                               class="mt-0.5 h-4 w-4 border-white/25 bg-white/10 text-violet-500 focus:ring-violet-500">
                        <span class="text-sm text-slate-100 font-medium">{{ $fact->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
            <a href="{{ route('home') }}" class="text-sm text-slate-400 hover:text-white transition">
                &larr; Kembali ke Beranda
            </a>
            <button type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full bg-gradient-to-r from-violet-600 to-purple-500 text-white text-sm font-semibold shadow-lg shadow-violet-600/35 hover:from-violet-500 hover:to-purple-400 transition cursor-pointer">
                <span>Lihat Rekomendasi</span>
                <span aria-hidden="true">&rarr;</span>
            </button>
        </div>
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const f01 = document.querySelector('input[data-fact-code="F01"]');
    const f02 = document.querySelector('input[data-fact-code="F02"]');
    const f07 = document.querySelector('input[data-fact-code="F07"]');

    if (!f07) return;

    const handleLightUsageTrigger = (event) => {
        if (event.target.checked) {
            f07.checked = true;
        }
    };

    if (f01) f01.addEventListener('change', handleLightUsageTrigger);
    if (f02) f02.addEventListener('change', handleLightUsageTrigger);
});
</script>
@endsection
