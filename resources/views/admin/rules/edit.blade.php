@extends('layouts.admin')

@section('title', 'Ubah Aturan')
@section('header', 'Ubah Aturan ' . $rule->code)

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6">
    <form action="{{ route('admin.rules.update', $rule) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        @include('admin.rules._form')
        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition cursor-pointer">
                Perbarui
            </button>
            <a href="{{ route('admin.rules.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
