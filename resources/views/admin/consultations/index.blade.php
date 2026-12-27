@extends('layouts.admin')

@section('title', 'Riwayat Konsultasi')
@section('header', 'Riwayat Konsultasi')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Kode Sesi</th>
                    <th class="px-5 py-3">Pengguna</th>
                    <th class="px-5 py-3">Jumlah Fakta</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($consultations as $item)
                    <tr>
                        <td class="px-5 py-3 font-bold text-indigo-700">{{ $item->session_code }}</td>
                        <td class="px-5 py-3 text-slate-900">{{ $item->user_name ?: 'Anonim' }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $item->facts_count }} fakta</td>
                        <td class="px-5 py-3">
                            @if($item->has_recommendation)
                                <span class="px-2.5 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-800">Ada Rekomendasi</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs bg-amber-100 text-amber-800">Tidak Ada Aturan Cocok</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-slate-500 text-xs">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.consultations.show', $item) }}" class="text-indigo-600 hover:underline font-medium">Detail</a>
                            <form action="{{ route('admin.consultations.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus riwayat konsultasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-slate-500">Belum ada riwayat konsultasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-200">
        {{ $consultations->links() }}
    </div>
</div>
@endsection
