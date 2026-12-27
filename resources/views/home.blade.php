@extends('layouts.app')

@section('title', 'Beranda - Sistem Pakar Pemilihan Spesifikasi Laptop')

@section('content')
{{-- Hero Section --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-10 sm:pt-10 sm:pb-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
        <div class="lg:col-span-7 space-y-5">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-medium bg-white/5 border border-white/10 text-slate-200">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Konsultasi Spesifikasi Gratis
            </span>

            <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-white leading-[1.15] tracking-tight">
                Pilih Spesifikasi Laptop
                <span class="block italic font-bold bg-gradient-to-r from-violet-400 via-purple-400 to-fuchsia-400 bg-clip-text text-transparent">
                    Tepat Sesuai Kebutuhan
                </span>
            </h1>

            <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-xl">
                Bingung menentukan prosesor, RAM, penyimpanan, dan kartu grafis yang sesuai?
                Jawab beberapa pertanyaan singkat mengenai aktivitas, beban kerja, dan anggaran Anda untuk mendapatkan rekomendasi yang akurat beserta alasannya.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                <a href="{{ route('consultation.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-violet-600 to-purple-500 text-white text-sm font-semibold shadow-lg shadow-violet-600/35 hover:from-violet-500 hover:to-purple-400 transition">
                    <span>Mulai Konsultasi</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
                <a href="#cara-kerja"
                   class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full border border-white/15 bg-white/5 text-slate-200 text-sm font-medium hover:bg-white/10 transition">
                    <span>Pelajari Cara Kerja</span>
                </a>
            </div>

            {{-- Highlight Ringkas --}}
            <div class="grid grid-cols-3 gap-3 sm:gap-4 pt-4 max-w-lg border-t border-white/10">
                <div>
                    <div class="text-base sm:text-lg font-bold text-white">Cepat</div>
                    <div class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Hasil instan</div>
                </div>
                <div>
                    <div class="text-base sm:text-lg font-bold text-white">Tanpa Login</div>
                    <div class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Langsung konsultasi</div>
                </div>
                <div>
                    <div class="text-base sm:text-lg font-bold text-white">Transparan</div>
                    <div class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Alasan jelas</div>
                </div>
            </div>
        </div>

        {{-- Visual Card Right --}}
        <div class="lg:col-span-5">
            <div class="relative rounded-3xl border border-white/15 bg-gradient-to-b from-white/[0.08] to-white/[0.02] p-5 sm:p-6 backdrop-blur-xl shadow-2xl shadow-violet-950/50">
                <div class="absolute -inset-0.5 rounded-3xl bg-gradient-to-br from-violet-500/20 to-purple-600/5 -z-10 blur-md"></div>

                <div class="flex items-center justify-between gap-2 mb-5">
                    <span class="text-xs font-semibold uppercase tracking-wider text-violet-300">Ringkasan Komponen</span>
                    <span class="px-2.5 py-1 rounded-full text-[11px] bg-violet-500/20 text-violet-200 border border-violet-400/20 shrink-0">
                        Analisis Kebutuhan
                    </span>
                </div>

                <div class="space-y-2.5">
                    <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-white/[0.04] border border-white/10">
                        <div class="min-w-0">
                            <div class="text-xs text-slate-400">Prosesor</div>
                            <div class="text-sm font-semibold text-white mt-0.5 truncate">Menyesuaikan beban kerja</div>
                        </div>
                        <span class="w-9 h-9 rounded-full bg-violet-500/20 text-violet-300 flex items-center justify-center text-[11px] font-bold shrink-0">CPU</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-white/[0.04] border border-white/10">
                        <div class="min-w-0">
                            <div class="text-xs text-slate-400">Memori (RAM)</div>
                            <div class="text-sm font-semibold text-white mt-0.5 truncate">Kapasitas optimal multitasking</div>
                        </div>
                        <span class="w-9 h-9 rounded-full bg-purple-500/20 text-purple-300 flex items-center justify-center text-[11px] font-bold shrink-0">RAM</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-white/[0.04] border border-white/10">
                        <div class="min-w-0">
                            <div class="text-xs text-slate-400">Penyimpanan &amp; Grafis</div>
                            <div class="text-sm font-semibold text-white mt-0.5 truncate">SSD &amp; GPU sesuai aktivitas</div>
                        </div>
                        <span class="w-9 h-9 rounded-full bg-indigo-500/20 text-indigo-300 flex items-center justify-center text-[11px] font-bold shrink-0">GPU</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Cara Kerja / Layanan Section --}}
<section id="cara-kerja" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 mb-6">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-violet-400">Cara Kerja</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-white mt-1">Bagaimana Sistem Membantu Anda</h2>
        </div>
        <p class="text-xs sm:text-sm text-slate-400 max-w-sm">
            Proses konsultasi dirancang ringkas agar siapa pun dapat menentukan spesifikasi laptop dengan percaya diri.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
        <div class="rounded-2xl p-5 sm:p-6 bg-gradient-to-br from-violet-600/90 to-purple-700/90 border border-violet-400/40 shadow-xl shadow-violet-900/40 text-white flex flex-col justify-between">
            <div>
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold text-sm mb-4">1</div>
                <h3 class="text-base sm:text-lg font-bold mb-1.5">Pilih Kebutuhan Anda</h3>
                <p class="text-sm text-violet-100 leading-relaxed">
                    Tentukan satu atau beberapa tujuan penggunaan laptop, beban aplikasi, serta kondisi anggaran Anda.
                </p>
            </div>
            <div class="mt-5 pt-3 border-t border-white/15 text-xs font-medium text-violet-100">
                Langkah Pertama &rarr;
            </div>
        </div>

        <div class="rounded-2xl p-5 sm:p-6 bg-white/[0.03] border border-white/10 hover:border-violet-500/40 transition backdrop-blur-md">
            <div class="w-9 h-9 rounded-xl bg-white/10 text-violet-300 flex items-center justify-center font-bold text-sm mb-4">2</div>
            <h3 class="text-base sm:text-lg font-bold text-white mb-1.5">Analisis Otomatis</h3>
            <p class="text-sm text-slate-300 leading-relaxed">
                Sistem mencocokkan seluruh kondisi yang Anda pilih secara terstruktur tanpa menebak-nebak rekomendasi.
            </p>
        </div>

        <div class="rounded-2xl p-5 sm:p-6 bg-white/[0.03] border border-white/10 hover:border-violet-500/40 transition backdrop-blur-md">
            <div class="w-9 h-9 rounded-xl bg-white/10 text-violet-300 flex items-center justify-center font-bold text-sm mb-4">3</div>
            <h3 class="text-base sm:text-lg font-bold text-white mb-1.5">Hasil &amp; Catatan Prioritas</h3>
            <p class="text-sm text-slate-300 leading-relaxed">
                Dapatkan rekomendasi prosesor, RAM, penyimpanan, dan grafis lengkap dengan catatan penting sesuai kondisi Anda.
            </p>
        </div>
    </div>
</section>

{{-- Bottom CTA Banner --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-6">
    <div class="rounded-3xl border border-white/15 bg-gradient-to-r from-white/[0.06] via-violet-950/40 to-white/[0.04] p-5 sm:p-7 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 sm:gap-6 backdrop-blur-xl">
        <div class="space-y-1">
            <h2 class="text-lg sm:text-2xl font-bold text-white">Siap Menentukan Spesifikasi Laptop Anda?</h2>
            <p class="text-xs sm:text-sm text-slate-300">Mulai konsultasi sekarang secara gratis tanpa perlu mendaftar.</p>
        </div>
        <a href="{{ route('consultation.create') }}"
           class="w-full md:w-auto shrink-0 inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-violet-600 to-purple-500 text-white text-sm font-semibold shadow-lg shadow-violet-600/30 hover:from-violet-500 hover:to-purple-400 transition">
            <span>Mulai Konsultasi</span>
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>
</section>
@endsection
