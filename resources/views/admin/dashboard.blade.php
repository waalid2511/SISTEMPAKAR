@extends('layouts.admin')

@section('title', 'Dasbor Admin')
@section('header', 'Dasbor Administrator')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <div class="text-xs text-slate-500">Total Fakta</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $totalFacts }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <div class="text-xs text-slate-500">Total Hipotesis</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $totalHypotheses }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <div class="text-xs text-slate-500">Total Aturan</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $totalRules }}</div>
    </div>
    <div class="bg-white rounded-xl border border-amber-200 bg-amber-50/40 p-4">
        <div class="text-xs text-amber-700">Perlu Validasi Pakar</div>
        <div class="text-2xl font-bold text-amber-700 mt-1">{{ $rulesNeedingValidation }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <div class="text-xs text-slate-500">Total Konsultasi</div>
        <div class="text-2xl font-bold text-indigo-600 mt-1">{{ $totalConsultations }}</div>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="font-semibold text-slate-900">Konsultasi Terbaru</h2>
        <a href="{{ route('admin.consultations.index') }}" class="text-xs font-medium text-indigo-600 hover:underline">
            Lihat Semua
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Pengguna</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Waktu</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($recentConsultations as $item)
                    <tr>
                        <td class="px-5 py-3 font-medium text-slate-900">{{ $item->session_code }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $item->user_name ?: 'Anonim' }}</td>
                        <td class="px-5 py-3">
                            @if($item->has_recommendation)
                                <span class="px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-800">Ada Rekomendasi</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-xs bg-amber-100 text-amber-800">Tidak Ada Aturan Cocok</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-slate-500 text-xs">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('admin.consultations.show', $item) }}" class="text-indigo-600 hover:underline text-xs font-medium">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-6 text-center text-slate-500">Belum ada riwayat konsultasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
