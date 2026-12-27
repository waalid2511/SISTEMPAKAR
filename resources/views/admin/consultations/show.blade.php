@extends('layouts.admin')

@section('title', 'Detail Konsultasi')
@section('header', 'Detail Konsultasi ' . $consultation->session_code)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.consultations.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Riwayat</a>
        <span class="text-xs text-slate-500">{{ $consultation->created_at->format('d/m/Y H:i') }}</span>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <span class="text-slate-500">Nama Pengguna:</span>
                <span class="font-semibold text-slate-900 ml-1">{{ $consultation->user_name ?: 'Anonim' }}</span>
            </div>
            <div>
                <span class="text-slate-500">Status Rekomendasi:</span>
                @if($consultation->has_recommendation)
                    <span class="ml-1 px-2.5 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-800">Ada Rekomendasi</span>
                @else
                    <span class="ml-1 px-2.5 py-0.5 rounded-full text-xs bg-amber-100 text-amber-800">Tidak Ada Aturan Cocok</span>
                @endif
            </div>
        </div>

        @if($consultation->has_recommendation)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-2">
                <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm">
                    <div class="text-xs text-slate-500">Prosesor</div>
                    <div class="font-semibold text-slate-900 mt-1">{{ $consultation->final_processor ?? '-' }}</div>
                </div>
                <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm">
                    <div class="text-xs text-slate-500">RAM</div>
                    <div class="font-semibold text-slate-900 mt-1">{{ $consultation->final_ram ?? '-' }}</div>
                </div>
                <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm">
                    <div class="text-xs text-slate-500">Penyimpanan</div>
                    <div class="font-semibold text-slate-900 mt-1">{{ $consultation->final_storage ?? '-' }}</div>
                </div>
                <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm">
                    <div class="text-xs text-slate-500">GPU</div>
                    <div class="font-semibold text-slate-900 mt-1">{{ $consultation->final_gpu ?? '-' }}</div>
                </div>
            </div>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <div>
            <h2 class="text-sm font-semibold text-slate-800 mb-2">Fakta Dipilih</h2>
            <div class="flex flex-wrap gap-2">
                @foreach($consultation->facts as $fact)
                    <span class="px-3 py-1 rounded-lg bg-slate-100 border border-slate-200 text-xs">
                        <strong class="text-indigo-700">{{ $fact->code }}</strong> {{ $fact->name }}
                    </span>
                @endforeach
            </div>
        </div>

        <div>
            <h2 class="text-sm font-semibold text-slate-800 mb-2">Aturan Aktif</h2>
            @forelse($consultation->triggered_rules ?? [] as $rule)
                <div class="text-sm py-1.5 border-b border-slate-100 last:border-0 flex items-center gap-2">
                    <span class="font-bold text-indigo-700">{{ $rule['code'] }}</span>
                    <code class="text-xs bg-slate-100 px-2 py-0.5 rounded">{{ $rule['expression'] }}</code>
                    @if(!empty($rule['needs_expert_validation']))
                        <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Perlu validasi pakar</span>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">Tidak ada aturan yang aktif.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
