@extends('layouts.siswa')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Pengajuan & Status Judul TA</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola pengajuan judul Tugas Akhir dan pantau persetujuan dari Guru Pembimbing.</p>
        </div>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold space-y-1">
            <p class="font-bold">Terjadi kesalahan input:</p>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Informasi Guru Pembimbing -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-600 text-white font-bold rounded-xl flex items-center justify-center text-xs shadow-xs">
                {{ strtoupper(substr($guruPembimbing->name ?? 'G', 0, 2)) }}
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-semibold uppercase">Guru Pembimbing Ditugaskan</p>
                <h3 class="font-bold text-slate-800 text-sm">{{ $guruPembimbing->name ?? 'Belum Ditentukan (Hubungi Admin Sekolah)' }}</h3>
            </div>
        </div>
    </div>

    <!-- KARTU STATUS PENGAJUAN JUDUL SAAT INI -->
    @if($judulTa)
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4 overflow-hidden">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="font-bold text-sm text-slate-800">Status Pengajuan Judul Terakhir</h3>
                @if($judulTa->status == 'disetujui')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 uppercase">Disetujui</span>
                @elseif(in_array($judulTa->status, ['revisi', 'perlu_revisi']))
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 uppercase">Perlu Revisi</span>
                @elseif($judulTa->status == 'ditolak')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 uppercase">Ditolak</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 uppercase">Menunggu Persetujuan</span>
                @endif
            </div>

            <!-- Judul & Deskripsi Aman -->
            <div class="space-y-2">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Judul Dituliskan:</span>
                <h4 class="font-bold text-slate-800 text-base leading-snug break-words">{{ $judulTa->judul }}</h4>
                
                <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px] pt-1">Deskripsi & Latar Belakang:</p>
                <div class="text-xs text-slate-600 leading-relaxed bg-slate-50 p-3.5 rounded-xl border border-slate-100 whitespace-pre-line max-h-48 overflow-y-auto break-words break-all">
                    {{ $judulTa->deskripsi }}
                </div>
            </div>

            <!-- Catatan Evaluasi dari Guru -->
            @if($judulTa->catatan_pembimbing)
                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-xs text-amber-900 space-y-1.5">
                    <p class="font-bold flex items-center gap-1.5 text-amber-800">
                        <svg class="w-4 h-4 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                        Catatan Evaluasi / Arahan Guru Pembimbing:
                    </p>
                    <div class="pl-5 leading-relaxed font-medium whitespace-pre-line max-h-36 overflow-y-auto break-words break-all">
                        "{{ $judulTa->catatan_pembimbing }}"
                    </div>
                </div>
            @endif
        </div>
    @else
        <!-- Tampilan Jika Belum Pernah Mengajukan Judul -->
        <div class="bg-amber-50 border border-amber-200 p-4 rounded-2xl text-amber-800 text-xs font-medium flex items-center gap-3">
            <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Anda belum memiliki pengajuan judul TA. Silakan isi form di bawah ini untuk mengajukan judul ke Guru Pembimbing.</span>
        </div>
    @endif

    <!-- FORM PENGAJUAN / REVISI JUDUL  -->
    @if(!$judulTa || in_array($judulTa->status, ['revisi', 'perlu_revisi', 'ditolak']))
        <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-200">
            <div class="border-b border-slate-100 pb-3 mb-4">
                <h3 class="font-bold text-base text-slate-800">
                    {{ $judulTa && in_array($judulTa->status, ['revisi', 'perlu_revisi']) ? 'Form Perbaikan Judul TA (Revisi Judul)' : 'Form Pengajuan Judul TA Baru' }}
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $judulTa && in_array($judulTa->status, ['revisi', 'perlu_revisi']) ? 'Perbaiki judul dan deskripsi sesuai catatan guru di atas, lalu kirim ulang untuk mendapatkan persetujuan.' : 'Isi usulan judul dan deskripsi gambaran umum Tugas Akhir Anda secara singkat dan jelas.' }}
                </p>
            </div>

            <form action="{{ route('siswa.judul.store') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Input Judul dengan Batas & Aturan -->
                <div x-data="{ title: '{{ old('judul', addslashes($judulTa->judul ?? '')) }}' }">
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="block text-xs font-semibold text-slate-700">Usulan Judul Tugas Akhir <span class="text-rose-500">*</span></label>
                        <span class="text-[10px] text-slate-400" x-text="title.length + '/150 karakter'"></span>
                    </div>
                    <input 
                        type="text" 
                        name="judul" 
                        x-model="title" 
                        maxlength="150"
                        placeholder="Contoh: Rancang Bangun Sistem Informasi Bimbingan TA Berbasis Web" 
                        class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" 
                        required>
                    <p class="text-[10px] text-slate-400 mt-1">Gunakan Kapital Baku pada awal kata (Title Case) dan hindari singkatan tidak umum.</p>
                </div>

                <!-- Input Deskripsi dengan Batas & Aturan -->
                <div x-data="{ desc: '{{ old('deskripsi', addslashes($judulTa->deskripsi ?? '')) }}' }">
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="block text-xs font-semibold text-slate-700">Deskripsi & Latar Belakang Singkat <span class="text-rose-500">*</span></label>
                        <span class="text-[10px] text-slate-400" x-text="desc.length + '/1000 karakter'"></span>
                    </div>
                    <textarea 
                        name="deskripsi" 
                        x-model="desc" 
                        maxlength="1000" 
                        rows="5" 
                        placeholder="Jelaskan secara singkat permasalahan yang ingin diselesaikan, solusi yang ditawarkan, serta ruang lingkup pengerjaan TA..." 
                        class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" 
                        required></textarea>
                    <p class="text-[10px] text-slate-400 mt-1">Jelaskan latar belakang, tujuan sistem, serta teknologi utama yang akan digunakan.</p>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/20 transition">
                        {{ $judulTa && in_array($judulTa->status, ['revisi', 'perlu_revisi']) ? 'Kirim Ulang Perbaikan Judul' : 'Kirim Pengajuan Judul' }}
                    </button>
                </div>
            </form>
        </div>
    @elseif($judulTa && $judulTa->status === 'menunggu')
        <div class="bg-blue-50 border border-blue-200 p-4 rounded-2xl text-blue-800 text-xs font-medium text-center">
            Formulir dikunci sementara karena judul Anda sedang <strong>menunggu persetujuan</strong> dari Guru Pembimbing.
        </div>
    @endif

</div>
@endsection