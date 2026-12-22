<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIBTA') }} - Portal Guru Pembimbing</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        *, *::before, *::after {
            animation-duration: 0s !important;
            animation-delay: 0s !important;
            transition-duration: 0s !important;
            transition-delay: 0s !important;
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-100 text-slate-800" x-data="{ sidebarOpen: true }">
    <div class="min-h-screen flex">
        
        <!-- SIDEBAR GURU  -->
        <aside 
            class="w-64 bg-slate-900 text-slate-300 flex flex-col justify-between fixed inset-y-0 z-50 shadow-xl"
            :class="sidebarOpen ? 'translate-x-0 w-64' : '-translate-x-full lg:translate-x-0 lg:w-0 lg:overflow-hidden'"
        >
            <div>
                <!-- Brand / Logo SIBTA -->
                <div class="p-6 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="bg-emerald-500 p-2 rounded-xl text-slate-900 font-bold shadow-md">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="font-extrabold text-white text-lg tracking-wide">SIBTA GURU</h1>
                            <p class="text-[10px] text-slate-400">SMK Marhas Margahayu</p>
                        </div>
                    </div>
                </div>

                <!-- Navigasi Menu Guru -->
                <nav class="p-4 space-y-1.5 text-sm font-medium">
                    <!-- Dashboard -->
                    <a href="{{ route('guru.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('guru.dashboard') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span class="whitespace-nowrap">Dashboard</span>
                    </a>

                    <!-- Siswa Bimbingan -->
                    <a href="{{ route('guru.siswa.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('guru.siswa.*') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                        <span class="whitespace-nowrap">Siswa Bimbingan</span>
                    </a>

                    <!-- Pengajuan Judul TA -->
                    <a href="{{ route('guru.judul.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('guru.judul.*') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span class="whitespace-nowrap">Pengajuan Judul TA</span>
                    </a>

                    <!-- Kelola Jadwal -->
                    <a href="{{ route('guru.jadwal.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('guru.jadwal.*') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="whitespace-nowrap">Kelola Jadwal</span>
                    </a>

                    <!-- Persetujuan Booking -->
                    <a href="{{ route('guru.booking.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('guru.booking.*') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="whitespace-nowrap">Persetujuan Booking</span>
                    </a>

                    <!-- Catatan Revisi & Riwayat -->
                    <a href="{{ route('guru.riwayat.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('guru.riwayat.*') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span class="whitespace-nowrap">Catatan &amp; Riwayat</span>
                    </a>
                </nav>
            </div>

            <!-- Footer Sidebar: Logout Center -->
            <div class="p-4 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2.5 px-4 py-3 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 hover:text-rose-300 text-sm font-bold">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar Sistem</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <div 
            class="flex-1 flex flex-col min-h-screen"
            :class="sidebarOpen ? 'md:ml-64' : 'md:ml-0'"
        >
            <!-- TOP NAVBAR -->
            <header class="bg-white border-b border-slate-200 sticky top-0 z-40 py-3 px-6 flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl text-slate-600 hover:bg-slate-100 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <span class="text-sm font-semibold text-slate-600 hidden sm:inline-block">Portal Guru Pembimbing</span>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                        <div class="w-10 h-10 bg-emerald-600 text-white rounded-full flex items-center font-bold text-sm justify-center shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name ?? 'G', 0, 2)) }}
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-base font-bold text-slate-800 leading-tight">{{ Auth::user()->name }}</p>
                            <p class="text-xs font-medium text-slate-500 font-mono mt-0.5">{{ Auth::user()->nis_nip ?? 'NIP -' }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- ISI KONTEN -->
            <main class="flex-1 bg-slate-50 p-4 md:p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>