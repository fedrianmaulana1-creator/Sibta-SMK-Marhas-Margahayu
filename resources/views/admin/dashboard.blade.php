@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    <!-- Notifikasi Sukses / Error -->
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-bold flex items-center justify-between">
            <span>✓ {{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold space-y-1">
            <p class="font-bold">Gagal menyimpan pengumuman:</p>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <!-- WELCOME BANNER -->
    <div class="relative bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 rounded-2xl p-6 md:p-8 text-white shadow-lg overflow-hidden flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="relative z-10 max-w-2xl">
            <span class="bg-blue-500/30 text-blue-300 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider border border-blue-400/20">Portal Administrator SIBTA</span>
            <h2 class="text-2xl md:text-3xl font-extrabold mt-3 tracking-tight">Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}!</h2>
            <p class="text-xs md:text-sm text-slate-300 mt-1.5 leading-relaxed">
                Kelola dan pantau seluruh aktivitas bimbingan tugas akhir siswa SMK Marhas Margahayu secara terstruktur.
            </p>
            <div class="flex flex-wrap items-center gap-2 mt-4 text-xs text-slate-300">
                <div class="flex items-center gap-2 bg-white/10 backdrop-blur-md px-3 py-1.5 rounded-lg border border-white/10">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y | H:i') }} WIB</span>
                </div>
                <a href="{{ route('admin.laporan.index') }}" class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-lg transition shadow-xs">
                    Lihat Rekap Laporan →
                </a>
            </div>
        </div>
    </div>

    <!-- 4 KARTU METRIK UTAMA -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Total Siswa -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-5 text-white shadow-md shadow-blue-500/20 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-blue-100 uppercase tracking-wider">Total Siswa TA</p>
                <h3 class="text-3xl font-extrabold mt-1">{{ $totalSiswa }}</h3>
                <span class="text-[10px] text-blue-100 font-semibold inline-block mt-2 bg-blue-700/40 px-2 py-0.5 rounded-md">
                    ✓ {{ $siswaSiapSidang ?? 0 }} Siswa Siap Sidang
                </span>
            </div>
            <div class="p-3.5 bg-white/20 backdrop-blur-sm rounded-xl">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
            </div>
        </div>

        <!-- Total Guru Pembimbing -->
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-5 text-white shadow-md shadow-emerald-500/20 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-emerald-100 uppercase tracking-wider">Guru Pembimbing</p>
                <h3 class="text-3xl font-extrabold mt-1">{{ $totalGuru }}</h3>
                <span class="text-[10px] text-emerald-100 font-semibold inline-block mt-2 bg-emerald-700/40 px-2 py-0.5 rounded-md">
                    {{ $siswaSudahPlotting ?? 0 }}/{{ $totalSiswa }} Siswa Terplotting
                </span>
            </div>
            <div class="p-3.5 bg-white/20 backdrop-blur-sm rounded-xl">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>

        <!-- Jumlah Pengajuan Judul TA -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-5 text-white shadow-md shadow-purple-500/20 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-purple-100 uppercase tracking-wider">Judul Tugas Akhir</p>
                <h3 class="text-3xl font-extrabold mt-1">{{ $totalJudulTA }}</h3>
                <span class="text-[10px] text-purple-100 font-semibold inline-block mt-2 bg-purple-700/40 px-2 py-0.5 rounded-md">
                    {{ $judulDisetujui ?? 0 }} Disetujui • {{ $judulMenunggu ?? 0 }} Menunggu
                </span>
            </div>
            <div class="p-3.5 bg-white/20 backdrop-blur-sm rounded-xl">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <!-- Jumlah Booking Bimbingan -->
        <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-5 text-white shadow-md shadow-amber-500/20 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-amber-100 uppercase tracking-wider">Booking Bimbingan</p>
                <h3 class="text-3xl font-extrabold mt-1">{{ $totalBooking }}</h3>
                <span class="text-[10px] text-amber-100 font-semibold inline-block mt-2 bg-orange-700/40 px-2 py-0.5 rounded-md">
                    {{ $bookingMenunggu ?? 0 }} Menunggu Persetujuan
                </span>
            </div>
            <div class="p-3.5 bg-white/20 backdrop-blur-sm rounded-xl">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        </div>

    </div>

    <!-- SEBARAN 2 JURUSAN RESMI & STATUS PLOTTING -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Jurusan 1: Teknik Mesin & Otomotif -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 uppercase">Kompetensi Keahlian</span>
                    <a href="{{ route('admin.siswa.index', ['jurusan' => 'Teknik Mesin & Otomotif']) }}" class="text-[11px] font-bold text-blue-600 hover:underline">Detail →</a>
                </div>
                <h4 class="font-bold text-slate-800 text-sm mt-3">Teknik Mesin &amp; Otomotif</h4>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-4 pt-3 border-t border-slate-100 text-xs">
                <div class="bg-slate-50 p-2.5 rounded-xl">
                    <p class="text-[10px] text-slate-400 font-semibold">Siswa TA</p>
                    <p class="text-lg font-extrabold text-slate-800">{{ $siswaTmo ?? 0 }}</p>
                </div>
                <div class="bg-slate-50 p-2.5 rounded-xl">
                    <p class="text-[10px] text-slate-400 font-semibold">Guru Pembimbing</p>
                    <p class="text-lg font-extrabold text-slate-800">{{ $guruTmo ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Jurusan 2: Pengembangan Perangkat Lunak dan Gim -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 uppercase">Kompetensi Keahlian</span>
                    <a href="{{ route('admin.siswa.index', ['jurusan' => 'Pengembangan Perangkat Lunak dan Gim']) }}" class="text-[11px] font-bold text-blue-600 hover:underline">Detail →</a>
                </div>
                <h4 class="font-bold text-slate-800 text-sm mt-3">Pengembangan Perangkat Lunak dan Gim</h4>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-4 pt-3 border-t border-slate-100 text-xs">
                <div class="bg-slate-50 p-2.5 rounded-xl">
                    <p class="text-[10px] text-slate-400 font-semibold">Siswa TA</p>
                    <p class="text-lg font-extrabold text-slate-800">{{ $siswaPplg ?? 0 }}</p>
                </div>
                <div class="bg-slate-50 p-2.5 rounded-xl">
                    <p class="text-[10px] text-slate-400 font-semibold">Guru Pembimbing</p>
                    <p class="text-lg font-extrabold text-slate-800">{{ $guruPplg ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Status Plotting Pembimbing -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">Status Plotting</span>
                    <a href="{{ route('admin.plotting.index') }}" class="text-[11px] font-bold text-blue-600 hover:underline">Kelola →</a>
                </div>
                <h4 class="font-bold text-slate-800 text-sm mt-3">Penetapan Guru Pembimbing</h4>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-4 pt-3 border-t border-slate-100 text-xs">
                <div class="bg-emerald-50/70 p-2.5 rounded-xl border border-emerald-100">
                    <p class="text-[10px] text-emerald-700 font-semibold">Sudah Plotting</p>
                    <p class="text-lg font-extrabold text-emerald-800">{{ $siswaSudahPlotting ?? 0 }}</p>
                </div>
                <div class="bg-amber-50/70 p-2.5 rounded-xl border border-amber-100">
                    <p class="text-[10px] text-amber-700 font-semibold">Belum Plotting</p>
                    <p class="text-lg font-extrabold text-amber-800">{{ $siswaBelumPlotting ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- GRID TENGAH: Ringkasan Booking Terbaru & CRUD Pengumuman Penting -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Ringkasan Booking Terbaru -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 lg:col-span-2 min-w-0">
            <div class="flex items-center justify-between mb-4">
                <h4 class="font-bold text-slate-800 text-sm">Ringkasan Booking Bimbingan Terbaru</h4>
                <a href="{{ route('admin.booking.index') }}" class="text-xs text-blue-600 hover:underline font-bold">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="p-3">No</th>
                            <th class="p-3">Siswa &amp; Kelas</th>
                            <th class="p-3">Pembimbing</th>
                            <th class="p-3">Tanggal / Jam</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($recentBookings as $index => $booking)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="p-3 font-bold text-slate-600">{{ $index + 1 }}</td>
                                <td class="p-3">
                                    <p class="font-semibold text-slate-800">{{ $booking->siswa->name ?? 'Siswa Tidak Ditemukan' }}</p>
                                    @if($booking->siswa && ($booking->siswa->kelas || $booking->siswa->jurusan))
                                        <p class="text-[10px] text-slate-400 mt-0.5">
                                            {{ $booking->siswa->kelas ?? '' }} {{ $booking->siswa->jurusan ? '• ' . $booking->siswa->jurusan : '' }}
                                        </p>
                                    @endif
                                </td>
                                <td class="p-3 text-slate-600">
                                    {{ $booking->schedule->guru->name ?? '-' }}
                                </td>
                                <td class="p-3 text-slate-500 whitespace-nowrap">
                                    @if($booking->schedule)
                                        {{ \Carbon\Carbon::parse($booking->schedule->tanggal)->format('d/m/Y') }} 
                                        <span class="font-mono text-[11px]">({{ $booking->schedule->jam_mulai }})</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="p-3 whitespace-nowrap">
                                    @if($booking->status == 'disetujui')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">Disetujui</span>
                                    @elseif($booking->status == 'ditolak')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700 uppercase">Ditolak</span>
                                    @elseif($booking->status == 'selesai')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-700 uppercase">Selesai</span>
                                    @elseif($booking->status == 'dibatalkan')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 uppercase">Dibatalkan</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">Menunggu</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-slate-400">Belum ada riwayat booking bimbingan terbaru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Notifikasi & Pengumuman Penting (CRUD + PDF) -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 lg:col-span-1 min-w-0 flex flex-col justify-between" x-data="{ openTambah: false, editData: null }">
            <div class="min-w-0">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div class="min-w-0">
                        <h4 class="font-bold text-slate-800 text-sm">Pengumuman Penting</h4>
                        <p class="text-[11px] text-slate-400">Tampil otomatis di dashboard penerima</p>
                    </div>
                    <button type="button" @click="openTambah = true" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs shrink-0">
                        + Buat
                    </button>
                </div>

                <div class="space-y-3 max-h-[380px] overflow-y-auto overflow-x-hidden pr-1">
                    @forelse($pengumumanList ?? [] as $item)
                        <div class="p-3.5 border rounded-xl space-y-2 overflow-hidden {{ $item->is_active ? 'bg-slate-50 border-slate-200' : 'bg-slate-100/70 border-slate-200 opacity-60' }}">
                            <div class="flex flex-wrap items-center justify-between gap-1">
                                <div class="flex flex-wrap items-center gap-1.5 min-w-0">
                                    @if($item->prioritas === 'mendesak')
                                        <span class="px-2 py-0.5 bg-rose-100 text-rose-700 text-[9px] font-bold rounded uppercase">Mendesak</span>
                                    @elseif($item->prioritas === 'penting')
                                        <span class="px-2 py-0.5 bg-amber-100 text-amber-700 text-[9px] font-bold rounded uppercase">Penting</span>
                                    @else
                                        <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-[9px] font-bold rounded uppercase">Info</span>
                                    @endif

                                    <span class="px-2 py-0.5 bg-slate-200 text-slate-700 text-[9px] font-bold rounded uppercase">
                                        {{ $item->target_role === 'semua' ? 'Guru & Siswa' : $item->target_role }}
                                    </span>

                                    @if(!$item->is_active)
                                        <span class="px-1.5 py-0.5 bg-slate-300 text-slate-700 text-[9px] font-bold rounded">Off</span>
                                    @endif
                                </div>
                                <span class="text-[10px] text-slate-400 shrink-0">{{ $item->created_at->format('d M Y') }}</span>
                            </div>

                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 break-words">{{ $item->judul }}</p>
                                <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed break-words whitespace-pre-line">{{ $item->isi }}</p>
                            </div>

                            @if($item->file_path)
                                <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" title="{{ $item->file_name }}" class="flex items-center gap-1.5 max-w-full px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-[11px] font-bold">
                                    <span class="shrink-0">📄</span>
                                    <span class="truncate">{{ $item->file_name }}</span>
                                </a>
                            @endif

                            <div class="pt-2 border-t border-slate-200/70 flex items-center justify-end gap-2">
                                <button type="button" @click="editData = {{ $item->toJson() }}" class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg text-[11px] font-bold">
                                    Edit
                                </button>
                                <form action="{{ route('admin.pengumuman.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-[11px] font-bold">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200">
                            <p class="text-xs text-slate-400">Belum ada pengumuman aktif.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- MODAL TAMBAH PENGUMUMAN -->
            <div x-show="openTambah" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
                <div @click.outside="openTambah = false" class="bg-white rounded-2xl border border-slate-200 w-full max-w-lg p-6 space-y-4 shadow-xl">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h4 class="font-bold text-base text-slate-800">Buat Pengumuman Baru</h4>
                        <button type="button" @click="openTambah = false" class="text-slate-400 hover:text-slate-600 text-sm font-bold">✕</button>
                    </div>
                    <form action="{{ route('admin.pengumuman.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Pengumuman <span class="text-rose-500">*</span></label>
                            <input type="text" name="judul" required placeholder="Contoh: Template Laporan Tugas Akhir 2026" class="w-full text-xs rounded-xl border-slate-300">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tujuan Penerima</label>
                                <select name="target_role" class="w-full text-xs rounded-xl border-slate-300">
                                    <option value="semua">Semua (Guru &amp; Siswa)</option>
                                    <option value="siswa">Khusus Siswa TA</option>
                                    <option value="guru">Khusus Guru Pembimbing</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat Prioritas</label>
                                <select name="prioritas" class="w-full text-xs rounded-xl border-slate-300">
                                    <option value="penting">Penting (Kuning)</option>
                                    <option value="mendesak">Mendesak (Merah)</option>
                                    <option value="info">Informasi (Biru)</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Pengumuman <span class="text-rose-500">*</span></label>
                            <textarea name="isi" rows="4" required placeholder="Tuliskan isi pengumuman atau instruksi unduh dokumen..." class="w-full text-xs rounded-xl border-slate-300"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">
                                Lampiran Dokumen PDF <span class="text-slate-400 font-normal">(Opsional, Maks. 5 MB)</span>
                            </label>
                            <input type="file" name="lampiran" accept="application/pdf" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 border border-slate-300 rounded-xl p-1">
                        </div>
                        <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                            <button type="button" @click="openTambah = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold">Publikasikan</button>
                        </div>
                    </form>
                </div>
            </div>

                       <!-- MODAL EDIT PENGUMUMAN -->
            <div x-show="editData !== null" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
                <template x-if="editData">
                    <div @click.outside="editData = null" class="bg-white rounded-2xl border border-slate-200 w-full max-w-lg p-6 space-y-4 shadow-xl">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h4 class="font-bold text-base text-slate-800">Edit Pengumuman</h4>
                            <button type="button" @click="editData = null" class="text-slate-400 hover:text-slate-600 text-sm font-bold">✕</button>
                        </div>
                        <form :action="'/admin/pengumuman/' + editData.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Pengumuman <span class="text-rose-500">*</span></label>
                                <input type="text" name="judul" x-model="editData.judul" required class="w-full text-xs rounded-xl border-slate-300">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tujuan Penerima</label>
                                    <select name="target_role" x-model="editData.target_role" class="w-full text-xs rounded-xl border-slate-300">
                                        <option value="semua">Semua (Guru &amp; Siswa)</option>
                                        <option value="siswa">Khusus Siswa TA</option>
                                        <option value="guru">Khusus Guru Pembimbing</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat Prioritas</label>
                                    <select name="prioritas" x-model="editData.prioritas" class="w-full text-xs rounded-xl border-slate-300">
                                        <option value="penting">Penting (Kuning)</option>
                                        <option value="mendesak">Mendesak (Merah)</option>
                                        <option value="info">Informasi (Biru)</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Pengumuman <span class="text-rose-500">*</span></label>
                                <textarea name="isi" rows="4" x-model="editData.isi" required class="w-full text-xs rounded-xl border-slate-300"></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">
                                    Ganti / Tambah Lampiran PDF <span class="text-slate-400 font-normal">(Opsional, Maks. 5 MB)</span>
                                </label>
                                <template x-if="editData.file_name">
                                    <div class="mb-2 flex items-center justify-between bg-slate-100 px-3 py-2 rounded-lg text-xs min-w-0">
                                        <span class="font-medium text-slate-700 truncate" x-text="'File saat ini: ' + editData.file_name"></span>
                                        <label class="flex items-center gap-1.5 text-rose-600 font-bold shrink-0 ml-2">
                                            <input type="checkbox" name="hapus_lampiran" value="1" class="rounded border-slate-300 text-rose-600">
                                            Hapus PDF
                                        </label>
                                    </div>
                                </template>
                                <input type="file" name="lampiran" accept="application/pdf" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 border border-slate-300 rounded-xl p-1">
                            </div>
                            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                                <input type="checkbox" name="is_active" value="1" :checked="editData.is_active == 1" class="rounded border-slate-300 text-blue-600">
                                Tampilkan pengumuman ini di dashboard penerima
                            </label>
                            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                                <button type="button" @click="editData = null" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </template>
            </div>
        </div>


    </div>

    <!-- GRID BAWAH: Pengajuan Judul TA Terbaru -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h4 class="font-bold text-slate-800 text-sm">Pengajuan Judul Tugas Akhir Terbaru</h4>
                <p class="text-xs text-slate-400">Daftar usulan judul TA terbaru dari siswa beserta status validasinya.</p>
            </div>
            <a href="{{ route('admin.judul.index') }}" class="text-xs text-blue-600 font-bold bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition">Kelola Judul TA →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold">
                    <tr>
                        <th class="p-3">Siswa &amp; Kelas</th>
                        <th class="p-3">Usulan Judul TA</th>
                        <th class="p-3">Guru Pembimbing</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($recentJuduls ?? [] as $judul)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-3 whitespace-nowrap">
                                <p class="font-bold text-slate-800">{{ $judul->siswa->name ?? '-' }}</p>
                                @if($judul->siswa && ($judul->siswa->kelas || $judul->siswa->jurusan))
                                    <p class="text-[10px] text-slate-400 mt-0.5">
                                        {{ $judul->siswa->kelas ?? '' }} {{ $judul->siswa->jurusan ? '• ' . $judul->siswa->jurusan : '' }}
                                    </p>
                                @endif
                            </td>
                            <td class="p-3 max-w-md">
                                <p class="font-semibold text-slate-800 line-clamp-1 break-words">{{ $judul->judul }}</p>
                            </td>
                            <td class="p-3 text-slate-600 whitespace-nowrap">
                                {{ $judul->guru->name ?? 'Belum Diplotting' }}
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                @if($judul->status == 'siap_sidang')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-700 uppercase">Siap Sidang</span>
                                @elseif($judul->status == 'disetujui')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">Disetujui</span>
                                @elseif(in_array($judul->status, ['revisi', 'perlu_revisi']))
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700 uppercase">Perlu Revisi</span>
                                @elseif($judul->status == 'ditolak')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 uppercase">Ditolak</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-slate-400">Belum ada pengajuan judul TA terbaru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection