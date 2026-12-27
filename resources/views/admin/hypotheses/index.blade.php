@extends('layouts.admin')

@section('title', 'Kelola Hipotesis')
@section('header', 'Data Hipotesis')

@section('content')
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-slate-600">Daftar hipotesis rekomendasi spesifikasi maupun catatan prioritas.</p>
    <a href="{{ route('admin.hypotheses.create') }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition">
        + Tambah Hipotesis
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Judul &amp; Deskripsi</th>
                    <th class="px-5 py-3">Jenis</th>
                    <th class="px-5 py-3">Tingkat Spesifikasi</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($hypotheses as $hypothesis)
                    <tr>
                        <td class="px-5 py-3 font-bold text-indigo-700 align-top">{{ $hypothesis->code }}</td>
                        <td class="px-5 py-3 align-top">
                            <div class="font-medium text-slate-900">{{ $hypothesis->title }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $hypothesis->description }}</div>
                        </td>
                        <td class="px-5 py-3 align-top">
                            @if($hypothesis->is_note)
                                <span class="px-2.5 py-0.5 rounded-full text-xs bg-amber-100 text-amber-800">Catatan / Prioritas</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs bg-indigo-100 text-indigo-800">Spesifikasi</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-xs text-slate-600 align-top space-y-0.5">
                            @if(! $hypothesis->is_note)
                                @if($hypothesis->processor_spec)<div>CPU (T{{ $hypothesis->processor_tier }}): {{ $hypothesis->processor_spec }}</div>@endif
                                @if($hypothesis->ram_spec)<div>RAM ({{ $hypothesis->ram_gb }} GB): {{ $hypothesis->ram_spec }}</div>@endif
                                @if($hypothesis->storage_spec)<div>Storage ({{ $hypothesis->storage_gb }} GB): {{ $hypothesis->storage_spec }}</div>@endif
                                @if($hypothesis->gpu_spec)<div>GPU (T{{ $hypothesis->gpu_tier }}): {{ $hypothesis->gpu_spec }}</div>@endif
                            @else
                                <span class="text-slate-400">Tidak mengubah angka spesifikasi</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap align-top">
                            <a href="{{ route('admin.hypotheses.edit', $hypothesis) }}" class="text-indigo-600 hover:underline font-medium">Ubah</a>
                            <form action="{{ route('admin.hypotheses.destroy', $hypothesis) }}" method="POST" class="inline" onsubmit="return confirm('Hapus hipotesis ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-6 text-center text-slate-500">Belum ada data hipotesis.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-200">
        {{ $hypotheses->links() }}
    </div>
</div>
@endsection
