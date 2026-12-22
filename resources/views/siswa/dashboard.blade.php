@extends('layouts.siswa')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-blue-950 p-6 md:p-8 rounded-2xl text-white shadow-md flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border border-slate-700/50">
        <div>
            <span class="px-3 py-1 bg-blue-500/20 text-blue-400 border border-blue-500/30 rounded-full text-[10px] font-bold tracking-wide uppercase">
                Siswa Tugas Akhir
            </span>
            <h2 class="text-2xl md:text-3xl font-extrabold mt-2">Selamat Datang, {{ $siswa->name }}!</h2>
            <p class="text-xs text-slate-300 mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1">
                <span>NIS: <span class="font-mono font-bold">{{ $siswa->nis_nip ?? '-' }}</span></span>
                <span class="text-slate-600">|</span>
                <span>Kelas: <span class="font-bold text-indigo-300">{{ $siswa->kelas ?? 'Belum Diatur' }}</span></span>
                <span class="text-slate-600">|</span>
                <span>Jenis Kelamin: <span class="font-bold text-emerald-300">{{ $siswa->jenis_kelamin ?? 'Belum Diatur' }}</span></span>
                <span class="text-slate-600">|</span>
                <span>Jurusan: <span class="font-bold text-blue-300">{{ $siswa->jurusan ?? 'Belum Diatur' }}</span></span>
            </p>
        </div>
        <div class="bg-slate-800/80 px-4 py-3 rounded-xl border border-slate-700 text-right hidden sm:block shrink-0">
            <p class="text-[10px] text-slate-400 font-medium">Hari Ini</p>
            <p class="text-xs font-bold text-blue-400">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
    </div>

    <!-- Pengumuman Penting (Kartu Simpel & Anti-Melebar) -->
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

    <!-- Banner Status Siap Sidang (Muncul Otomatis Jika Sudah Ditandai Guru) -->
    @if($progress['siap_sidang'])
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white p-5 rounded-2xl shadow-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-white/15 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </div>
                <div>
                    <span class="px-2 py-0.5 rounded bg-white/20 text-[10px] font-bold uppercase tracking-wider">Rekomendasi Pembimbing</span>
                    <h3 class="font-bold text-base mt-1">Selamat! Anda Dinyatakan Siap Mengikuti Sidang Tugas Akhir</h3>
                    <p class="text-xs text-purple-100 mt-0.5">Guru pembimbing telah memverifikasi seluruh tahapan bimbingan Anda.</p>
                </div>
            </div>
            <a href="{{ route('siswa.revisi.cetakPdf') }}" class="px-4 py-2 bg-white text-purple-700 hover:bg-purple-50 rounded-xl text-xs font-bold shadow-sm transition shrink-0">
                Cetak Kartu Bimbingan
            </a>
        </div>
    @endif

    <!-- Tracker 4 Tahapan Progress Tugas Akhir -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-bold text-base text-slate-800">Progress Tahapan Tugas Akhir Anda</h3>
                <p class="text-xs text-slate-500">Pantau kelolosan setiap tahap bimbingan hingga rekomendasi sidang.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-32 h-2 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full {{ $progress['siap_sidang'] ? 'bg-purple-600' : 'bg-blue-600' }}" @style(['width' => $progress['persen'] . '%'])></div>
                </div>
                <span class="font-mono font-extrabold text-xs {{ $progress['siap_sidang'] ? 'text-purple-600' : 'text-blue-600' }}">{{ $progress['persen'] }}%</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Tahap 1 -->
            <div class="p-3.5 rounded-xl border {{ $progress['judul_acc'] ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[10px] font-extrabold uppercase {{ $progress['judul_acc'] ? 'text-emerald-700' : 'text-slate-400' }}">1. Judul TA</span>
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase {{ $progress['judul_acc'] ? 'bg-emerald-600 text-white' : 'bg-amber-100 text-amber-700' }}">
                        {{ $progress['judul_acc'] ? 'ACC' : 'Proses' }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-600">{{ $progress['judul_acc'] ? 'Judul TA telah disetujui pembimbing.' : 'Menunggu persetujuan judul TA.' }}</p>
            </div>

            <!-- Tahap 2 -->
            <div class="p-3.5 rounded-xl border {{ $progress['booking_count'] > 0 ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[10px] font-extrabold uppercase {{ $progress['booking_count'] > 0 ? 'text-emerald-700' : 'text-slate-400' }}">2. Jadwal Bimbingan</span>
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase {{ $progress['booking_count'] > 0 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }}">
                        {{ $progress['booking_count'] > 0 ? $progress['booking_count'] . 'x Sesi' : 'Belum' }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-600">{{ $progress['booking_count'] > 0 ? 'Sesi jadwal bimbingan sudah berjalan.' : 'Silakan booking jadwal bimbingan.' }}</p>
            </div>

            <!-- Tahap 3 -->
            <div class="p-3.5 rounded-xl border {{ $progress['log_count'] > 0 ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[10px] font-extrabold uppercase {{ $progress['log_count'] > 0 ? 'text-emerald-700' : 'text-slate-400' }}">3. Catatan Revisi</span>
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase {{ $progress['log_count'] > 0 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }}">
                        {{ $progress['log_count'] > 0 ? $progress['log_count'] . ' Log' : 'Kosong' }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-600">{{ $progress['log_count'] > 0 ? 'Riwayat revisi tercatat oleh guru.' : 'Belum ada catatan revisi bab.' }}</p>
            </div>

            <!-- Tahap 4 -->
            <div class="p-3.5 rounded-xl border {{ $progress['siap_sidang'] ? 'bg-purple-50 border-purple-200' : 'bg-slate-50 border-slate-200' }}">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[10px] font-extrabold uppercase {{ $progress['siap_sidang'] ? 'text-purple-700' : 'text-slate-400' }}">4. Kelayakan Sidang</span>
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase {{ $progress['siap_sidang'] ? 'bg-purple-600 text-white' : 'bg-slate-200 text-slate-600' }}">
                        {{ $progress['siap_sidang'] ? 'Siap Sidang' : 'Belum' }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-600">{{ $progress['siap_sidang'] ? 'Anda sudah dinyatakan siap sidang.' : 'Menunggu rekomendasi akhir guru.' }}</p>
            </div>
        </div>
    </div>

    <!-- Grid Status Guru Pembimbing & Status Judul TA -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        
        <!-- Card 1: Informasi Guru Pembimbing -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between min-w-0">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Guru Pembimbing Anda</p>
                @if($guruPembimbing)
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-emerald-600 text-white font-bold rounded-2xl flex items-center justify-center text-base shadow-sm flex-shrink-0">
                            {{ strtoupper(substr($guruPembimbing->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-slate-800 text-base truncate">{{ $guruPembimbing->name }}</h3>
                            <p class="text-xs text-slate-500 font-mono mt-0.5">NIP: {{ $guruPembimbing->nis_nip ?? '-' }}</p>
                            <p class="text-xs text-slate-500 font-mono truncate">{{ $guruPembimbing->email }}</p>
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Belum di-plotting Guru Pembimbing oleh Administrator. Silakan hubungi admin sekolah.</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Card 2: Status Judul TA -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between overflow-hidden min-w-0">
            <div>
                <div class="flex justify-between items-center mb-3">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Status Judul Tugas Akhir</p>
                    <a href="{{ route('siswa.judul.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 flex-shrink-0">Detail Judul &rarr;</a>
                </div>

                @if($judulTa)
                    <div class="space-y-2">
                        <h4 class="font-bold text-slate-800 text-sm line-clamp-1 break-words" title="{{ $judulTa->judul }}">{{ $judulTa->judul }}</h4>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-slate-500">Status:</span>
                            @if($judulTa->status == 'disetujui')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">Disetujui</span>
                            @elseif(in_array($judulTa->status, ['revisi', 'perlu_revisi']))
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700 uppercase">Perlu Revisi</span>
                            @elseif($judulTa->status == 'ditolak')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 uppercase">Ditolak</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">Menunggu Peninjauan</span>
                            @endif
                        </div>
                        @if($judulTa->catatan_pembimbing)
                            <div class="text-xs text-slate-600 bg-slate-50 p-2.5 rounded-xl border border-slate-100 mt-2 max-h-24 overflow-y-auto break-words break-all whitespace-pre-line">
                                <strong>Catatan Guru:</strong> {{ $judulTa->catatan_pembimbing }}
                            </div>
                        @endif
                    </div>
                @else
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-600 text-xs space-y-2">
                        <p class="font-semibold">Anda belum mengajukan Judul Tugas Akhir.</p>
                        <a href="{{ route('siswa.judul.index') }}" class="inline-block px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold transition">Ajukan Judul Sekarang</a>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <!-- Grid Dua Kolom: Agenda Bimbingan Terdekat & Log Revisi -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Left: Jadwal Bimbingan Disetujui Terdekat -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between overflow-hidden min-w-0">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-base text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Jadwal Bimbingan Terdekat
                    </h3>
                    <a href="{{ route('siswa.booking.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 flex-shrink-0">Booking Bimbingan &rarr;</a>
                </div>

                @if($bookingTerdekat)
                    <div class="p-4 rounded-xl border border-blue-100 bg-blue-50/50 space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-bold uppercase">Disetujui</span>
                            <span class="text-xs font-bold text-blue-700 font-mono">
                                {{ \Carbon\Carbon::parse($bookingTerdekat->schedule->tanggal)->translatedFormat('l, d F Y') }}
                            </span>
                        </div>
                        <p class="text-xs font-bold text-slate-800 font-mono">
                            Jam: {{ $bookingTerdekat->schedule->jam_mulai }} - {{ $bookingTerdekat->schedule->jam_selesai }} WIB
                        </p>
                        <div class="text-xs text-slate-600 bg-white/70 p-2.5 rounded-lg border border-blue-100/50 max-h-24 overflow-y-auto break-words break-all whitespace-pre-line">
                            <strong>Catatan Guru:</strong> {{ $bookingTerdekat->catatan_guru ?? 'Tidak ada catatan khusus.' }}
                        </div>
                    </div>
                @else
                    <div class="p-8 text-center border border-dashed border-slate-200 rounded-xl">
                        <p class="text-xs text-slate-400">Belum ada agenda bimbingan tatap muka yang disetujui.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Catatan Revisi Terbaru -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between overflow-hidden min-w-0">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-base text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        Catatan Revisi Terbaru
                    </h3>
                    <a href="{{ route('siswa.revisi.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 flex-shrink-0">Lihat Semua &rarr;</a>
                </div>

                <div class="space-y-3">
                    @forelse($revisiTerbaru as $rev)
                        <div class="p-3.5 rounded-xl border border-slate-100 hover:bg-slate-50 transition flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <span class="px-2 py-0.5 bg-slate-800 text-white rounded text-[9px] font-bold inline-block">{{ $rev->bab_bimbingan }}</span>
                                <p class="text-xs text-slate-700 mt-1 line-clamp-2 font-medium break-words break-all" title="{{ $rev->catatan_revisi }}">
                                    {{ $rev->catatan_revisi }}
                                </p>
                            </div>
                            <span class="px-2 py-0.5 text-[9px] font-bold rounded uppercase whitespace-nowrap flex-shrink-0 {{ $rev->status_kemajuan == 'ACC Bab' ? 'bg-emerald-100 text-emerald-700' : ($rev->status_kemajuan == 'Selesai TA' ? 'bg-purple-100 text-purple-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $rev->status_kemajuan }}
                            </span>
                        </div>
                    @empty
                        <div class="p-8 text-center border border-dashed border-slate-200 rounded-xl">
                            <p class="text-xs text-slate-400">Belum ada catatan revisi dari Guru Pembimbing.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

</div>
@endsection