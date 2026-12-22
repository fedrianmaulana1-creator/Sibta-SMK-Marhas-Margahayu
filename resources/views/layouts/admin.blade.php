<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIBTA') }} - Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/@hotwired/turbo@8/dist/turbo.es2017-umd.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        html {
            overflow-y: scroll;
            scrollbar-gutter: stable;
        }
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
        
        <!-- SIDEBAR KIRI -->
        <aside 
            class="w-64 bg-slate-900 text-slate-300 flex flex-col justify-between fixed inset-y-0 z-50 shadow-xl"
            :class="sidebarOpen ? 'translate-x-0 w-64' : '-translate-x-full lg:translate-x-0 lg:w-0 lg:overflow-hidden'"
        >
            <div>
                <!-- Brand / Logo SIBTA -->
                <div class="p-6 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="bg-amber-500 p-2 rounded-xl text-slate-900 font-bold shadow-md">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="font-extrabold text-white text-lg tracking-wide">SIBTA</h1>
                            <p class="text-[10px] text-slate-400">Sistem Informasi Bimbingan Tugas Akhir</p>
                        </div>
                    </div>
                </div>

                <!-- Navigasi Menu Sidebar -->
                <nav class="p-4 space-y-1.5 text-sm font-medium" x-data="{ openUsers: {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.guru.*') || request()->routeIs('admin.siswa.*') ? 'true' : 'false' }} }">
                    
                    <!-- Menu Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span class="whitespace-nowrap">Dashboard</span>
                    </a>
                    
                    <!-- DROPDOWN: Data Pengguna -->
                    <div>
                        <button @click="openUsers = !openUsers" class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white font-medium">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span class="whitespace-nowrap">Kelola Pengguna</span>
                            </div>
                            <svg class="w-4 h-4 transform" :class="openUsers ? 'rotate-180 text-white' : 'text-slate-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Submenu Pilihan -->
                        <div x-show="openUsers" x-cloak class="pl-9 pr-2 py-2 space-y-1">
                            <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-lg text-xs {{ request()->routeIs('admin.users.index') && request('tab') !== 'admin' ? 'bg-blue-600/20 text-blue-400 font-bold' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                                - Semua Pengguna
                            </a>
                            <a href="{{ route('admin.siswa.index') }}" class="block px-3 py-2 rounded-lg text-xs {{ request()->routeIs('admin.siswa.*') ? 'bg-blue-600/20 text-blue-400 font-bold' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                                - Data Siswa
                            </a>
                            <a href="{{ route('admin.guru.index') }}" class="block px-3 py-2 rounded-lg text-xs {{ request()->routeIs('admin.guru.*') ? 'bg-blue-600/20 text-blue-400 font-bold' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                                - Data Guru
                            </a>
                            <a href="{{ route('admin.users.index', ['tab' => 'admin', 'role' => 'admin']) }}" class="block px-3 py-2 rounded-lg text-xs {{ request()->routeIs('admin.users.index') && request('tab') === 'admin' ? 'bg-blue-600/20 text-blue-400 font-bold' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                                - Data Admin
                            </a>
                        </div>
                    </div>

                    <!-- Menu Plotting Pembimbing -->
                    <a href="{{ route('admin.plotting.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.plotting.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        <span class="whitespace-nowrap">Plotting Pembimbing</span>
                    </a>

                    <!-- Menu Jadwal Bimbingan -->
                    <a href="{{ route('admin.jadwal.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.jadwal.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="whitespace-nowrap">Jadwal Bimbingan</span>
                    </a>

                    <!-- Menu Persetujuan Booking -->
                    <a href="{{ route('admin.booking.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.booking.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="whitespace-nowrap">Persetujuan Booking</span>
                    </a>

                    <!-- Menu Data Judul TA -->
                    <a href="{{ route('admin.judul.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.judul.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span class="whitespace-nowrap">Data Judul TA</span>
                    </a>

                    <!-- Menu Catatan Revisi -->
                    <a href="{{ route('admin.riwayat.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.riwayat.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span class="whitespace-nowrap">Catatan Revisi</span>
                    </a>

                    <!-- Menu Laporan -->
                    <a href="{{ route('admin.laporan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.laporan.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span class="whitespace-nowrap">Laporan</span>
                    </a>
                </nav>
            </div>

            <!-- Footer Sidebar: Tombol Keluar Center -->
            <div class="p-4 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}" data-turbo="false">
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
                
                <!-- Tombol  -->
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <span class="text-sm font-semibold text-slate-600 hidden sm:inline-block">Admin Control Panel</span>
                </div>

                <!-- Right Notif & User Badge -->
                <div class="flex items-center gap-4 ml-auto">
                    <button class="relative p-2 text-slate-400 hover:text-slate-600 rounded-full hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></span>
                    </button>

                    <!-- Profil Admin -->
                    <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                        <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center font-bold text-sm justify-center shadow-sm">
                            AD
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-base font-bold text-slate-800 leading-tight">{{ Auth::user()->name ?? 'Administrator' }}</p>
                            <p class="text-xs font-medium text-slate-500 mt-0.5">Super Admin</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- ISI KONTEN (Yield) -->
            <main class="flex-1 bg-slate-50 p-4 md:p-6">
                @yield('content')
            </main>
        </div>

    </div>
</body>
</html>
