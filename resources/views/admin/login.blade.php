@extends('layouts.app')

@section('title', 'Login Admin - Sistem Pakar Laptop')

@section('content')
<section class="max-w-md mx-auto px-4 py-14 sm:py-20">
    <div class="rounded-3xl border border-white/15 bg-white/[0.04] backdrop-blur-xl shadow-2xl p-6 sm:p-8">
        <div class="mb-6">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-violet-500/15 text-violet-300 border border-violet-500/30">
                Akses Administrator
            </span>
            <h1 class="text-2xl font-bold text-white mt-3">Login Administrator</h1>
            <p class="text-sm text-slate-400 mt-1">Masuk untuk mengelola fakta, hipotesis, aturan, dan riwayat konsultasi.</p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-200 mb-1.5">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-white/15 bg-white/5 px-3.5 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30 outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-200 mb-1.5">Kata Sandi</label>
                <input type="password" id="password" name="password" required
                       class="w-full rounded-xl border border-white/15 bg-white/5 px-3.5 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30 outline-none">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-300">
                <input type="checkbox" name="remember" class="rounded border-white/25 bg-white/10 text-violet-500 focus:ring-violet-500">
                <span>Ingat saya</span>
            </label>

            <button type="submit"
                    class="w-full py-3 rounded-full bg-gradient-to-r from-violet-600 to-purple-500 text-white font-semibold text-sm shadow-lg shadow-violet-600/30 hover:from-violet-500 hover:to-purple-400 transition cursor-pointer">
                Masuk
            </button>
        </form>
    </div>
</section>
@endsection
