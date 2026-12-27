<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Sistem Pakar Laptop')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <aside class="w-full md:w-64 bg-slate-900 text-slate-200 flex-shrink-0 flex flex-col">
            <div class="px-5 h-16 flex items-center justify-between border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-white tracking-tight flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-indigo-500 text-white flex items-center justify-center text-xs font-extrabold">SP</span>
                    <span>Admin Pakar</span>
                </a>
                <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-white">Lihat Situs</a>
            </div>

            <nav class="p-3 space-y-1 flex-1 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    Dasbor
                </a>
                <a href="{{ route('admin.facts.index') }}"
                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.facts.*') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    Data Fakta
                </a>
                <a href="{{ route('admin.hypotheses.index') }}"
                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.hypotheses.*') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    Data Hipotesis
                </a>
                <a href="{{ route('admin.rules.index') }}"
                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.rules.*') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    Aturan IF-THEN
                </a>
                <a href="{{ route('admin.consultations.index') }}"
                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.consultations.*') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    Riwayat Konsultasi
                </a>
            </nav>

            <div class="p-4 border-t border-slate-800">
                <p class="text-xs text-slate-400 truncate mb-2">{{ auth()->user()->name }}</p>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-xs font-medium bg-slate-800 text-slate-200 hover:bg-rose-600 hover:text-white transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-6 h-16 flex items-center justify-between">
                <h1 class="text-lg font-semibold text-slate-900 truncate">@yield('header', 'Dasbor Admin')</h1>
                <a href="{{ route('consultation.create') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800">
                    Uji Konsultasi &rarr;
                </a>
            </header>

            <main class="p-4 sm:p-6 flex-1">
                @if(session('sukses'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('sukses') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
