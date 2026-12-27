@extends('layouts.admin')

@section('title', 'Kelola Aturan IF-THEN')
@section('header', 'Aturan IF-THEN')

@section('content')
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-slate-600">Daftar aturan produksi IF-THEN (mendukung operator AND dan NOT).</p>
    <a href="{{ route('admin.rules.create') }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition">
        + Tambah Aturan
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Ekspresi IF-THEN</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Validasi Pakar</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($rules as $rule)
                    <tr>
                        <td class="px-5 py-3 font-bold text-indigo-700">{{ $rule->code }}</td>
                        <td class="px-5 py-3">
                            <code class="text-xs bg-slate-100 px-2.5 py-1 rounded text-slate-800">{{ $rule->expression }}</code>
                            @if($rule->hypothesis)
                                <div class="text-xs text-slate-500 mt-1">{{ $rule->hypothesis->title }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            @if($rule->is_active)
                                <span class="px-2.5 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs bg-slate-200 text-slate-700">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <form action="{{ route('admin.rules.toggle-validation', $rule) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-medium cursor-pointer transition {{ $rule->needs_expert_validation ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                    {{ $rule->needs_expert_validation ? 'Perlu Validasi Pakar' : 'Tervalidasi' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.rules.edit', $rule) }}" class="text-indigo-600 hover:underline font-medium">Ubah</a>
                            <form action="{{ route('admin.rules.destroy', $rule) }}" method="POST" class="inline" onsubmit="return confirm('Hapus aturan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-6 text-center text-slate-500">Belum ada aturan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-200">
        {{ $rules->links() }}
    </div>
</div>
@endsection
