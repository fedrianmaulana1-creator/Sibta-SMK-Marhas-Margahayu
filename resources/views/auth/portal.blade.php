<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Akses SIBTA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen flex flex-col justify-start items-center pt-12 px-4">

    <!-- Header Portal dengan Logo Sekolah -->
    <div class="mb-10 text-center flex flex-col items-center">
        <!-- Panggil file logo dari folder public/images/logo-sekolah.png -->
        <img src="{{ asset('images/smk marhas margahayu.png') }}" alt="Logo SMK Marhas Margahayu" class="h-44 w-auto mb-4 object-contain">
        
        <h2 class="text-4xl font-extrabold text-gray-800">SIBTA</h2>
        <p class="text-base font-medium text-gray-500 mt-1">Sistem Bimbingan Tugas Akhir Sekolah</p>
    </div>

    <!-- Container Card (Siswa & Guru) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full max-w-4xl">
        
        <!-- Card 1: Login Siswa -->
        <a href="{{ route('login', ['role' => 'siswa']) }}" 
           class="flex flex-col items-center justify-center p-10 bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-lg hover:border-blue-500 transition-all duration-300 group text-center">
            <div class="w-28 h-28 mb-5 flex items-center justify-center bg-blue-50 rounded-full group-hover:scale-105 transition-transform duration-300">
                <svg class="w-14 h-14 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <h3 class="font-bold text-2xl text-gray-800 mb-2">SISWA</h3>
            <p class="text-sm text-gray-500">Klik untuk masuk ke halaman login siswa.</p>
        </a>

        <!-- Card 2: Login Guru -->
        <a href="{{ route('login', ['role' => 'guru']) }}" 
           class="flex flex-col items-center justify-center p-10 bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-lg hover:border-emerald-500 transition-all duration-300 group text-center">
            <div class="w-28 h-28 mb-5 flex items-center justify-center bg-emerald-50 rounded-full group-hover:scale-105 transition-transform duration-300">
                <svg class="w-14 h-14 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="font-bold text-2xl text-gray-800 mb-2">GURU</h3>
            <p class="text-sm text-gray-500">Klik untuk masuk ke halaman login guru.</p>
        </a>

    </div>

</body>
</html>