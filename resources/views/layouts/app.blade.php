<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pakar Spesifikasi Laptop')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0b0914] text-slate-100 flex flex-col antialiased selection:bg-violet-500/30 selection:text-violet-200 relative overflow-x-hidden">
    {{-- Ambient Purple Glow Background --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[42rem] h-[24rem] rounded-full bg-violet-600/20 blur-[130px]"></div>
        <div class="absolute top-1/2 -right-40 w-[28rem] h-[28rem] rounded-full bg-purple-700/15 blur-[140px]"></div>
        <div class="absolute -bottom-32 -left-32 w-[26rem] h-[26rem] rounded-full bg-indigo-700/15 blur-[130px]"></div>
    </div>

    <header class="sticky top-0 z-30 border-b border-white/10 bg-[#0b0914]/85 backdrop-blur-xl">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[70px] flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 font-bold text-white tracking-tight shrink-0">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 text-white flex items-center justify-center text-sm font-extrabold shadow-lg shadow-violet-600/30">
                    PL
                </span>
                <div class="leading-tight">
                    <span class="block text-sm sm:text-base font-bold">PakarLaptop</span>
                    <span class="hidden sm:block text-[11px] font-normal text-slate-400">Panduan Spesifikasi</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-medium">
                <a href="{{ route('home') }}"
                   class="transition py-1 {{ request()->routeIs('home') ? 'text-white border-b-2 border-violet-500' : 'text-slate-400 hover:text-white' }}">
                    Beranda
                </a>
                <a href="{{ route('consultation.create') }}"
                   class="transition py-1 {{ request()->routeIs('consultation.*') ? 'text-white border-b-2 border-violet-500' : 'text-slate-400 hover:text-white' }}">
                    Konsultasi
                </a>
            </nav>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('consultation.create') }}"
                   class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-violet-600 to-purple-500 text-white text-xs sm:text-sm font-semibold shadow-lg shadow-violet-600/30 hover:from-violet-500 hover:to-purple-400 transition shrink-0">
                    <span>Mulai Konsultasi</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>

                <button type="button"
                        id="mobile-menu-btn"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-white/15 bg-white/5 text-slate-200 hover:bg-white/10 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-white/10 bg-[#0f0c1d]/95 backdrop-blur-xl px-4 py-4 space-y-2">
            <a href="{{ route('home') }}"
               class="block px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('home') ? 'bg-violet-600/20 text-white border border-violet-500/30' : 'text-slate-300 hover:bg-white/5' }}">
                Beranda
            </a>
            <a href="{{ route('consultation.create') }}"
               class="block px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('consultation.*') ? 'bg-violet-600/20 text-white border border-violet-500/30' : 'text-slate-300 hover:bg-white/5' }}">
                Konsultasi
            </a>
            <a href="{{ route('consultation.create') }}"
               class="sm:hidden flex items-center justify-center gap-2 w-full mt-2 px-4 py-2.5 rounded-full bg-gradient-to-r from-violet-600 to-purple-500 text-white text-sm font-semibold shadow-lg shadow-violet-600/30">
                <span>Mulai Konsultasi</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </header>

    <main class="flex-1 w-full">
        @if(session('sukses'))
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-5">
                <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200 backdrop-blur-md">
                    {{ session('sukses') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-white/10 bg-[#0b0914]/70 mt-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400 text-center sm:text-left">
            <p>Sistem Pakar Pemilihan Spesifikasi Laptop Sesuai Kebutuhan</p>
            <p>Panduan Spesifikasi Laptop</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', () => {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    menuBtn.setAttribute('aria-expanded', String(!isHidden));
                });
            }
        });
    </script>
</body>
</html>
