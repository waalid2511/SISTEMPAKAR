@extends('layouts.admin')

@section('title', 'Kelola Fakta')
@section('header', 'Data Fakta')

@section('content')
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-slate-600">Daftar fakta yang digunakan dalam konsultasi dan kondisi aturan.</p>
    <a href="{{ route('admin.facts.create') }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition">
        + Tambah Fakta
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Nama Fakta</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Urutan</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($facts as $fact)
                    <tr>
                        <td class="px-5 py-3 font-bold text-indigo-700">{{ $fact->code }}</td>
                        <td class="px-5 py-3 text-slate-900">{{ $fact->name }}</td>
                        <td class="px-5 py-3">
                            @php
                                $labels = ['usage' => 'Tujuan Penggunaan', 'condition' => 'Kondisi Tambahan', 'budget' => 'Anggaran'];
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs bg-slate-100 text-slate-700">
                                {{ $labels[$fact->category] ?? $fact->category }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-slate-600">{{ $fact->sort_order }}</td>
                        <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.facts.edit', $fact) }}" class="text-indigo-600 hover:underline font-medium">Ubah</a>
                            <form action="{{ route('admin.facts.destroy', $fact) }}" method="POST" class="inline" onsubmit="return confirm('Hapus fakta ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-6 text-center text-slate-500">Belum ada data fakta.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-200">
        {{ $facts->links() }}
    </div>
</div>
@endsection
