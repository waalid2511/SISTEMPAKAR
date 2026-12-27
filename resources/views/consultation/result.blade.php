@extends('layouts.app')

@section('title', 'Hasil Rekomendasi Laptop')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-10 sm:py-12 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-violet-500/15 text-violet-300 border border-violet-500/30">
                Hasil Analisis
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-2">Hasil Rekomendasi Spesifikasi Laptop</h1>
            @if($consultation->user_name)
                <p class="text-sm text-slate-300 mt-1">Untuk: <span class="font-semibold text-white">{{ $consultation->user_name }}</span></p>
            @endif
        </div>
        <a href="{{ route('consultation.create') }}"
           class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-violet-600 to-purple-500 text-white text-sm font-semibold shadow-lg shadow-violet-600/30 hover:from-violet-500 hover:to-purple-400 transition">
            <span>Konsultasi Ulang</span>
        </a>
    </div>

    @if(! $consultation->has_recommendation)
        <div class="rounded-2xl border border-amber-400/30 bg-amber-500/10 p-6 sm:p-8 space-y-3 backdrop-blur-md">
            <h2 class="text-lg font-bold text-amber-200">Tidak Ada Rekomendasi yang Dapat Dihasilkan</h2>
            <p class="text-sm text-amber-100/90 leading-relaxed">
                Kombinasi pilihan Anda belum cukup untuk menentukan spesifikasi laptop yang tepat.
                Silakan ulangi konsultasi dan lengkapi kondisi penggunaan Anda (misalnya memilih tingkat beban aplikasi).
            </p>
        </div>
    @else
        {{-- Ringkasan Spesifikasi Akhir --}}
        <div class="rounded-3xl border border-white/15 bg-white/[0.04] backdrop-blur-xl p-6 sm:p-8 shadow-xl shadow-violet-950/30">
            <h2 class="text-lg font-bold text-white mb-5">Spesifikasi yang Disarankan</h2>

            @if($consultation->final_processor || $consultation->final_ram || $consultation->final_storage || $consultation->final_gpu)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-violet-600/25 to-purple-700/15 border border-violet-400/30">
                        <div class="text-xs font-semibold uppercase tracking-wider text-violet-300">Prosesor</div>
                        <div class="text-base font-bold text-white mt-2">
                            {{ $consultation->final_processor ?? 'Menyesuaikan kebutuhan' }}
                        </div>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10">
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">RAM</div>
                        <div class="text-base font-bold text-white mt-2">
                            {{ $consultation->final_ram ?? 'Menyesuaikan kebutuhan' }}
                        </div>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10">
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Penyimpanan</div>
                        <div class="text-base font-bold text-white mt-2">
                            {{ $consultation->final_storage ?? 'Menyesuaikan kebutuhan' }}
                        </div>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10">
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Grafis / GPU</div>
                        <div class="text-base font-bold text-white mt-2">
                            {{ $consultation->final_gpu ?? 'Menyesuaikan kebutuhan' }}
                        </div>
                    </div>
                </div>
            @else
                <p class="text-sm text-slate-300">
                    Pilihan Anda menghasilkan catatan pertimbangan di bawah ini. Tambahkan tujuan penggunaan untuk mendapatkan rekomendasi komponen lengkap.
                </p>
            @endif

            @if($noteHypotheses->isNotEmpty())
                <div class="mt-6 pt-6 border-t border-white/10">
                    <h3 class="text-sm font-bold text-white mb-3">Catatan &amp; Prioritas Penting</h3>
                    <div class="space-y-2.5">
                        @foreach($noteHypotheses as $note)
                            <div class="rounded-xl border border-amber-400/30 bg-amber-500/10 px-4 py-3 text-sm text-amber-100">
                                {{ $note->description }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Penjelasan Alur Penalaran dalam Bahasa Awam --}}
    <div class="rounded-3xl border border-white/10 bg-white/[0.03] backdrop-blur-md p-6 sm:p-8 space-y-6">
        <div>
            <h2 class="text-lg font-bold text-white">Bagaimana Sistem Menentukan Rekomendasi Ini?</h2>
            <p class="text-xs text-slate-400 mt-1">Ringkasan pilihan Anda dan alasan terbentuknya rekomendasi di atas.</p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-slate-200 mb-2.5">1. Kebutuhan yang Anda Pilih</h3>
            @if($consultation->facts->isEmpty())
                <p class="text-sm text-slate-400">Tidak ada pilihan yang dimasukkan.</p>
            @else
                <div class="flex flex-wrap gap-2">
                    @foreach($consultation->facts as $fact)
                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs font-medium text-slate-200">
                            {{ ucfirst(preg_replace('/^Tujuan:\s*/i', '', $fact->name)) }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <h3 class="text-sm font-semibold text-slate-200 mb-2.5">2. Kesimpulan Berdasarkan Kebutuhan Tersebut</h3>
            @if($specHypotheses->isEmpty() && $noteHypotheses->isEmpty())
                <p class="text-sm text-slate-400">Belum ada kesimpulan yang dapat ditarik dari kombinasi pilihan di atas.</p>
            @else
                <div class="space-y-2.5">
                    @foreach($specHypotheses->merge($noteHypotheses)->sortBy('code') as $hypothesis)
                        <div class="rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm">
                            <div class="font-semibold text-violet-300">{{ $hypothesis->title }}</div>
                            <p class="text-slate-300 text-xs mt-1 leading-relaxed">{{ $hypothesis->description }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
