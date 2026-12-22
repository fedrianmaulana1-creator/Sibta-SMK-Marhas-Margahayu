@extends('layouts.guru')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 p-6 md:p-8 rounded-2xl text-white shadow-md flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border border-slate-700/50">
        <div>
            <span class="px-3 py-1 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded-full text-[10px] font-bold tracking-wide uppercase">
                Portal Guru Pembimbing
            </span>
            <h2 class="text-2xl md:text-3xl font-extrabold mt-2">Selamat Datang, {{ Auth::user()->name }}!</h2>
            <p class="text-xs text-slate-400 mt-1">Pantau dan kelola perkembangan bimbingan Tugas Akhir siswa SMK Marhas Margahayu.</p>
        </div>
        <div class="bg-slate-800/80 px-4 py-3 rounded-xl border border-slate-700 text-right hidden sm:block shrink-0">
            <p class="text-[10px] text-slate-400 font-medium">Hari Ini</p>
            <p class="text-xs font-bold text-emerald-400">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
    </div>

    <!-- Papan Pengumuman Resmi dari Admin  -->
    @if(isset($pengumumanList) && $pengumumanList->isNotEmpty())
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 space-y-3 min-w-0 overflow-hidden">
            <div class="flex items-center justify-between gap-2 min-w-0">
                <h4 class="font-bold text-slate-800 text-sm truncate">Pengumuman Penting</h4>
                <span class="text-[11px] text-slate-400 shrink-0">{{ $pengumumanList->count() }} Informasi</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 min-w-0">
                @foreach($pengumumanList as $info)
                    <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-2 overflow-hidden flex flex-col justify-between min-w-0">
                        <div class="space-y-1.5 min-w-0">
                            <div class="flex items-center justify-between gap-2 min-w-0">
                                @if($info->prioritas === 'mendesak')
                                    <span class="px-2 py-0.5 bg-rose-100 text-rose-700 text-[9px] font-bold rounded uppercase shrink-0">Mendesak</span>
                                @elseif($info->prioritas === 'penting')
                                    <span class="px-2 py-0.5 bg-amber-100 text-amber-700 text-[9px] font-bold rounded uppercase shrink-0">Penting</span>
                                @else
                                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-[9px] font-bold rounded uppercase shrink-0">Info</span>
                                @endif
                                <span class="text-[10px] text-slate-400 shrink-0">{{ $info->created_at->format('d M Y') }}</span>
                            </div>

                            <p class="text-xs font-bold text-slate-800 break-words [overflow-wrap:anywhere]">{{ $info->judul }}</p>
                            <p class="text-[11px] text-slate-600 leading-relaxed break-words [overflow-wrap:anywhere] whitespace-pre-line">{{ $info->isi }}</p>
                        </div>

                        @if($info->file_path)
                            <div class="pt-1 min-w-0">
                                <a href="{{ asset('storage/' . $info->file_path) }}" target="_blank" download="{{ $info->file_name }}" title="{{ $info->file_name }}" class="inline-flex items-center gap-1.5 max-w-full px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-[11px] font-bold min-w-0">
                                    <span class="shrink-0">📄</span>
                                    <span class="truncate">{{ $info->file_name }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Banner Alert Info Penting  -->
    @if($revisiDiperbaikiCount > 0)
        <div class="bg-indigo-50 border border-indigo-200 text-indigo-800 px-4 py-3.5 rounded-2xl text-xs font-semibold flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 shrink-0 animate-pulse"></span>
                <span>Terdapat <strong>{{ $revisiDiperbaikiCount }} catatan revisi</strong> yang sudah dikonfirmasi selesai diperbaiki oleh siswa dan menunggu pengecekan Anda.</span>
            </div>
            <a href="{{ route('guru.riwayat.index') }}" class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-[11px] font-bold transition shrink-0 text-center">
                Tinjau Revisi &rarr;
            </a>
        </div>
    @endif

    <!-- 4 Cards Stat Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Stat 1: Total Siswa Bimbingan -->
        <a href="{{ route('guru.siswa.index') }}" class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 hover:border-blue-300 transition flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Siswa Bimbingan</p>
                <h3 class="text-2xl font-black text-slate-800 mt-1">{{ $totalSiswa }} <span class="text-xs font-medium text-slate-400">Siswa</span></h3>
            </div>
            <div class="w-11 h-11 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center font-bold shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
            </div>
        </a>

        <!-- Stat 2: Pengajuan Judul Perlu Ditinjau -->
        <a href="{{ route('guru.judul.index') }}" class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 hover:border-amber-300 transition flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Judul Perlu Ditinjau</p>
                <h3 class="text-2xl font-black text-amber-600 mt-1">{{ $pengajuanJudulPending }} <span class="text-xs font-medium text-slate-400">Judul</span></h3>
            </div>
            <div class="w-11 h-11 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center font-bold shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </a>

        <!-- Stat 3: Booking Menunggu Persetujuan -->
        <a href="{{ route('guru.booking.index', ['status' => 'menunggu']) }}" class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 hover:border-rose-300 transition flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Booking Menunggu</p>
                <h3 class="text-2xl font-black text-rose-600 mt-1">{{ $bookingPending }} <span class="text-xs font-medium text-slate-400">Booking</span></h3>
            </div>
            <div class="w-11 h-11 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center font-bold shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>

        <!-- Stat 4: Siswa Siap Sidang -->
        <a href="{{ route('guru.siswa.index') }}" class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 hover:border-purple-300 transition flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Siswa Siap Sidang</p>
                <h3 class="text-2xl font-black text-purple-600 mt-1">{{ $siswaSiapSidang }} <span class="text-xs font-medium text-slate-400">/ {{ $totalSiswa }}</span></h3>
            </div>
            <div class="w-11 h-11 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center font-bold shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>

    </div>

    <!-- Grid Dua Kolom: Jadwal Hari Ini & Permintaan Booking -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Left: Jadwal Bimbingan Hari Ini -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between min-w-0">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-base text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Jadwal Bimbingan Hari Ini
                    </h3>
                    <a href="{{ route('guru.jadwal.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700">Kelola Jadwal &rarr;</a>
                </div>

                <div class="space-y-3">
                    @forelse($jadwalHariIni as $jadwal)
                        @php
                            $bookingDisetujui = $jadwal->bookings->whereIn('status', ['disetujui', 'selesai']);
                            $bookingMenunggu  = $jadwal->bookings->where('status', 'menunggu');
                            $jumlahTerisi     = $bookingDisetujui->count();
                            $kuotaMax         = $jadwal->kuota ?? 1;
                        @endphp

                        <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/70 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-bold text-slate-800 font-mono">
                                    {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }} WIB
                                </p>
                                <div class="flex items-center gap-1.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        Kuota: {{ $jumlahTerisi }}/{{ $kuotaMax }} Siswa
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $jumlahTerisi >= $kuotaMax || $jadwal->status == 'dipesan' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }}">
                                        {{ $jumlahTerisi >= $kuotaMax ? 'Penuh' : $jadwal->status }}
                                    </span>
                                </div>
                            </div>

                            <!-- Daftar Siswa yang Dipesan  -->
                            <div class="text-[11px] text-slate-600">
                                @if($jumlahTerisi > 0)
                                    <p class="font-semibold text-slate-500 mb-1">
                                        Dipesan oleh ({{ $jumlahTerisi }} Siswa):
                                    </p>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($bookingDisetujui as $itemBooking)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-800 font-bold text-[11px]">
                                                {{ $itemBooking->siswa->name ?? 'Siswa' }}
                                                @if($itemBooking->siswa && $itemBooking->siswa->kelas)
                                                    <span class="text-[10px] font-semibold text-indigo-600">({{ $itemBooking->siswa->kelas }})</span>
                                                @endif
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-slate-400 italic">Belum ada siswa yang disetujui pada slot ini.</p>
                                @endif

                                @if($bookingMenunggu->count() > 0)
                                    <p class="text-[10px] font-bold text-amber-600 mt-1.5">
                                        + {{ $bookingMenunggu->count() }} siswa masih menunggu persetujuan pada slot ini
                                    </p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center border border-dashed border-slate-200 rounded-xl">
                            <p class="text-xs text-slate-400">Tidak ada agenda bimbingan untuk hari ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Notifikasi & Permintaan Booking Masuk -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between min-w-0">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-base text-slate-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            Permintaan Booking Masuk
                        </h3>
                        @if($bookingPending > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700">
                                {{ $bookingPending }} Menunggu
                            </span>
                        @endif
                    </div>
                    <a href="{{ route('guru.booking.index', ['status' => 'menunggu']) }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700">Proses Semua &rarr;</a>
                </div>

                <div class="space-y-3">
                    @forelse($bookingMasuk as $booking)
                        @php
                            $peminatSlotIni = $jumlahPeminatPerJadwal[$booking->schedule_id] ?? 1;
                        @endphp

                        <a href="{{ route('guru.booking.index', ['status' => 'menunggu']) }}" class="p-3.5 rounded-xl border border-slate-100 hover:border-amber-200 hover:bg-amber-50/30 transition flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($booking->siswa->name ?? 'S', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <p class="text-xs font-bold text-slate-800 truncate">{{ $booking->siswa->name ?? 'Siswa' }}</p>
                                        @if($booking->siswa && $booking->siswa->kelas)
                                            <span class="px-1.5 py-0.5 rounded bg-indigo-50 text-indigo-700 text-[9px] font-bold">
                                                {{ $booking->siswa->kelas }}
                                            </span>
                                        @endif
                                        @if($booking->siswa && $booking->siswa->jenis_kelamin)
                                            <span class="text-[10px] text-slate-400">({{ $booking->siswa->jenis_kelamin }})</span>
                                        @endif
                                    </div>
                                    <p class="text-[10px] text-slate-500 font-mono mt-0.5">
                                        {{ \Carbon\Carbon::parse($booking->schedule->tanggal)->translatedFormat('d M Y') }}
                                        ({{ $booking->schedule->jam_mulai ?? '-' }} - {{ $booking->schedule->jam_selesai ?? '-' }})
                                    </p>
                                    @if($peminatSlotIni > 1)
                                        <p class="text-[10px] font-bold text-indigo-600 mt-0.5">
                                            Slot ini dipesan {{ $peminatSlotIni }} siswa (Kuota maks: {{ $booking->schedule->kuota ?? 1 }})
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-700 font-bold text-[9px] rounded-full uppercase shrink-0">Menunggu</span>
                        </a>
                    @empty
                        <div class="p-8 text-center border border-dashed border-slate-200 rounded-xl">
                            <p class="text-xs text-slate-400">Belum ada pengajuan booking bimbingan baru.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- Section Bawah: Info Catatan Revisi & Respon Perbaikan Siswa -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div class="flex flex-wrap items-center gap-2">
                <h3 class="font-bold text-base text-slate-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Info Catatan Revisi & Respon Siswa
                </h3>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">
                    {{ $totalPerluRevisi }} Sedang Revisi
                </span>
                @if($revisiDiperbaikiCount > 0)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-700">
                        {{ $revisiDiperbaikiCount }} Sudah Diperbaiki Siswa
                    </span>
                @endif
            </div>
            <a href="{{ route('guru.riwayat.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700">Kelola Catatan Revisi &rarr;</a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($revisiTerbaru as $log)
                <a href="{{ route('guru.riwayat.index', ['siswa_id' => $log->siswa_id]) }}" class="py-3.5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/80 px-2 rounded-xl transition">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-bold text-xs text-slate-800">{{ $log->siswa->name ?? 'Siswa' }}</span>
                            @if($log->siswa && $log->siswa->kelas)
                                <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-[10px] font-bold">
                                    {{ $log->siswa->kelas }}
                                </span>
                            @endif
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-bold">
                                {{ $log->bab_bimbingan }}
                            </span>
                            <span class="text-[10px] font-mono text-slate-400">
                                {{ \Carbon\Carbon::parse($log->tanggal_bimbingan)->translatedFormat('d M Y') }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-600 line-clamp-1">
                            {{ $log->catatan_revisi }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        @if($log->status_kemajuan == 'Perlu Revisi' && $log->is_diperbaiki_siswa)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-indigo-100 text-indigo-700 border border-indigo-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                                Siswa Sudah Perbaiki
                            </span>
                        @endif

                        @if($log->status_kemajuan == 'ACC Bab')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">ACC Bab</span>
                        @elseif($log->status_kemajuan == 'Selesai TA')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-100 text-purple-700 uppercase">Selesai TA</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">Perlu Revisi</span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="p-6 text-center border border-dashed border-slate-200 rounded-xl">
                    <p class="text-xs text-slate-400">Belum ada catatan revisi yang tercatat.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection