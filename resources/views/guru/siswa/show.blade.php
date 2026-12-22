@extends('layouts.guru')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    
    <!-- Top Bar Navigation -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('guru.siswa.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Siswa
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Tombol Pintas Tambah Catatan Revisi untuk Siswa Ini -->
            <a href="{{ route('guru.riwayat.index', ['open_modal' => 1, 'siswa_id' => $siswa->id]) }}"
               class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Catat Revisi Siswa Ini
            </a>

            <!-- Tombol Penanda Siap Sidang -->
            <form action="{{ route('guru.siswa.toggleSiapSidang', $siswa->id) }}" method="POST" class="inline">
                @csrf
                @method('PUT')
                @if($progress['siap_sidang'])
                    <button type="submit" class="px-4 py-2 bg-purple-100 hover:bg-purple-200 text-purple-800 border border-purple-200 text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Status: Siap Sidang (Batalkan)
                    </button>
                @else
                    <button type="submit" onclick="return confirm('Tandai siswa ini sudah menyelesaikan seluruh bimbingan dan SIAP SIDANG?')" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold rounded-xl shadow-md shadow-purple-600/20 transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Tandai Siap Sidang
                    </button>
                @endif
            </form>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <!-- Banner Status Siap Sidang (Jika Sudah Lolos Semua Tahap) -->
    @if($progress['siap_sidang'])
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white p-5 rounded-2xl shadow-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-white/15 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </div>
                <div>
                    <span class="px-2 py-0.5 rounded bg-white/20 text-[10px] font-bold uppercase tracking-wider">Rekomendasi Sidang</span>
                    <h4 class="font-bold text-base mt-1">Siswa Dinyatakan Siap Mengikuti Sidang Tugas Akhir</h4>
                    <p class="text-xs text-purple-100 mt-0.5">Seluruh tahapan pengajuan judul, jadwal bimbingan, dan revisi telah terpenuhi.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Informasi Profil Siswa -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-emerald-600 text-white rounded-2xl font-black text-xl flex items-center justify-center shadow-md shrink-0">
                {{ strtoupper(substr($siswa->name, 0, 1)) }}
            </div>
            <div>
                <h3 class="text-xl font-bold text-slate-800">{{ $siswa->name }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    NIS: <span class="font-mono font-bold text-slate-700">{{ $siswa->nis_nip ?? '-' }}</span>
                    &bull; Email: <span class="font-mono">{{ $siswa->email }}</span>
                </p>
                <div class="flex flex-wrap items-center gap-2 mt-2">
                    <span class="px-3 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                        Kelas: {{ $siswa->kelas ?? 'Belum diatur' }}
                    </span>
                    <span class="px-3 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                        {{ $siswa->jenis_kelamin ?? 'Jenis kelamin belum diatur' }}
                    </span>
                    <span class="px-3 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                        {{ $siswa->jurusan ?? 'Belum ada jurusan' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="w-full md:w-48 bg-slate-50 p-3 rounded-xl border border-slate-100 text-right">
            <p class="text-[10px] font-bold uppercase text-slate-400">Total Kemajuan</p>
            <p class="text-2xl font-black {{ $progress['siap_sidang'] ? 'text-purple-600' : 'text-emerald-600' }}">{{ $progress['persen'] }}%</p>
            <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden mt-1">
                <div class="h-full {{ $progress['siap_sidang'] ? 'bg-purple-600' : 'bg-emerald-500' }}" @style(['width' => $progress['persen'] . '%'])></div>
            </div>
        </div>
    </div>

    <!-- TRACKER 4 TAHAPAN PROGRESS TA -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">
        <div class="flex items-center justify-between">
            <h4 class="font-bold text-base text-slate-800">Peta Tahapan Pengerjaan Tugas Akhir</h4>
            <span class="text-[11px] font-semibold text-slate-500">Terintegrasi otomatis dari Judul, Booking & Riwayat</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <!-- Tahap 1: Judul TA -->
            <div class="p-4 rounded-xl border {{ $progress['judul_acc'] ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider {{ $progress['judul_acc'] ? 'text-emerald-700' : 'text-slate-400' }}">Tahap 1</span>
                    @if($progress['judul_acc'])
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-emerald-600 text-white uppercase">Lolos / ACC</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-amber-100 text-amber-700 uppercase">Proses</span>
                    @endif
                </div>
                <p class="font-bold text-xs text-slate-800">Persetujuan Judul TA</p>
                <p class="text-[11px] text-slate-600 mt-1 line-clamp-2">
                    {{ $judulAcc ? $judulAcc->judul : ($judulTa ? 'Status saat ini: ' . strtoupper($judulTa->status) : 'Belum mengajukan judul.') }}
                </p>
            </div>

            <!-- Tahap 2: Booking & Pelaksanaan Jadwal -->
            <div class="p-4 rounded-xl border {{ $progress['booking_count'] > 0 ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider {{ $progress['booking_count'] > 0 ? 'text-emerald-700' : 'text-slate-400' }}">Tahap 2</span>
                    @if($progress['booking_count'] > 0)
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-emerald-600 text-white uppercase">Terlaksana</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-slate-200 text-slate-600 uppercase">Belum Ada</span>
                    @endif
                </div>
                <p class="font-bold text-xs text-slate-800">Jadwal Bimbingan</p>
                <p class="text-[11px] text-slate-600 mt-1">
                    {{ $progress['booking_count'] }} sesi bimbingan disetujui / selesai terjadwal.
                </p>
            </div>

            <!-- Tahap 3: Catatan & ACC Revisi -->
            <div class="p-4 rounded-xl border {{ $progress['log_count'] > 0 ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider {{ $progress['log_count'] > 0 ? 'text-emerald-700' : 'text-slate-400' }}">Tahap 3</span>
                    @if($progress['log_count'] > 0)
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-emerald-600 text-white uppercase">Tercatat</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-slate-200 text-slate-600 uppercase">Kosong</span>
                    @endif
                </div>
                <p class="font-bold text-xs text-slate-800">Catatan & ACC Revisi</p>
                <p class="text-[11px] text-slate-600 mt-1">
                    {{ $progress['log_count'] }} log catatan revisi ({{ $progress['acc_bab_count'] }} Bab di-ACC).
                </p>
            </div>

            <!-- Tahap 4: Kelayakan Sidang -->
            <div class="p-4 rounded-xl border {{ $progress['siap_sidang'] ? 'bg-purple-50 border-purple-200' : 'bg-slate-50 border-slate-200' }}">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider {{ $progress['siap_sidang'] ? 'text-purple-700' : 'text-slate-400' }}">Tahap 4</span>
                    @if($progress['siap_sidang'])
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-purple-600 text-white uppercase">Siap Sidang</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-slate-200 text-slate-600 uppercase">Belum</span>
                    @endif
                </div>
                <p class="font-bold text-xs text-slate-800">Kesiapan Sidang Akhir</p>
                <p class="text-[11px] text-slate-600 mt-1">
                    {{ $progress['siap_sidang'] ? 'Siswa telah lolos seluruh bimbingan dan siap sidang.' : 'Klik tombol Tandai Siap Sidang jika semua bab tuntas.' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Riwayat Sesi Booking Jadwal (Dengan Pintasan ke Catatan Revisi) -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <h4 class="font-bold text-base text-slate-800 mb-3">Riwayat Jadwal Bimbingan Siswa</h4>
        <div class="space-y-2.5">
            @forelse($bookings as $bkg)
                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div>
                        <p class="font-bold text-slate-800">
                            {{ \Carbon\Carbon::parse($bkg->schedule->tanggal)->translatedFormat('d M Y') }}
                            <span class="font-mono font-normal text-slate-500">({{ $bkg->schedule->jam_mulai }} - {{ $bkg->schedule->jam_selesai }} WIB)</span>
                        </p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Topik siswa: {{ $bkg->catatan_siswa ?? '-' }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase
                            {{ $bkg->status == 'selesai' ? 'bg-blue-100 text-blue-700' : ($bkg->status == 'disetujui' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600') }}">
                            {{ $bkg->status }}
                        </span>

                        @if(in_array($bkg->status, ['disetujui', 'selesai']))
                            <a href="{{ route('guru.riwayat.index', [
                                'open_modal' => 1,
                                'siswa_id' => $siswa->id,
                                'tanggal' => $bkg->schedule->tanggal,
                                'catatan_awal' => $bkg->catatan_guru ?: $bkg->catatan_siswa,
                            ]) }}"
                               class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-[11px] font-bold transition">
                                + Catat ke Riwayat
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">Belum ada riwayat booking jadwal bimbingan.</p>
            @endforelse
        </div>
    </div>

    <!-- Riwayat Log Bimbingan & Revisi Siswa -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <h4 class="font-bold text-base text-slate-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            Riwayat Catatan Bimbingan & Revisi
        </h4>

        <div class="space-y-4">
            @forelse($riwayatBimbingan as $log)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="px-2.5 py-1 bg-slate-800 text-white rounded-lg text-[10px] font-bold">
                            {{ $log->bab_bimbingan }}
                        </span>
                        <span class="text-[11px] text-slate-500 font-mono">
                            {{ \Carbon\Carbon::parse($log->tanggal_bimbingan)->translatedFormat('d M Y') }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-700 leading-relaxed pt-1">
                        <strong>Catatan Guru:</strong> {{ $log->catatan_revisi }}
                    </p>
                    <div class="pt-2 border-t border-slate-200/60 flex justify-between items-center text-[11px]">
                        <span class="font-semibold text-slate-500">Status Kemajuan:</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase {{ $log->status_kemajuan == 'ACC Bab' ? 'bg-emerald-100 text-emerald-700' : ($log->status_kemajuan == 'Selesai TA' ? 'bg-purple-100 text-purple-700' : 'bg-amber-100 text-amber-700') }}">
                            {{ $log->status_kemajuan }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center border border-dashed border-slate-200 rounded-xl">
                    <p class="text-xs text-slate-400">Belum ada riwayat catatan bimbingan untuk siswa ini.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection