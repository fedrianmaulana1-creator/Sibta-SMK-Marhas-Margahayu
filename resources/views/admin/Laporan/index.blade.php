@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    <!-- Header Page & Tombol Ekspor -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Laporan Rekapitulasi Bimbingan</h2>
            <p class="text-xs text-slate-500 mt-1">
                Rekap data statistik seluruh aktivitas tugas akhir dan bimbingan siswa
                @if($jurusan ?? '')
                    — Jurusan <strong class="text-slate-700">{{ $jurusan }}</strong>
                @endif
            </p>
        </div>
        <div class="flex gap-2 print:hidden">
            <button onclick="window.print()" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak / PDF
            </button>
        </div>
    </div>

    <!-- Filter Jurusan & Periode Tanggal -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200 print:hidden">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex flex-col lg:flex-row items-end gap-3">
            <div class="w-full lg:w-64">
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Jurusan / Kompetensi Keahlian</label>
                <select name="jurusan" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Jurusan --</option>
                    <option value="Teknik Mesin & Otomotif" {{ ($jurusan ?? '') == 'Teknik Mesin & Otomotif' ? 'selected' : '' }}>Teknik Mesin &amp; Otomotif</option>
                    <option value="Pengembangan Perangkat Lunak dan Gim" {{ ($jurusan ?? '') == 'Pengembangan Perangkat Lunak dan Gim' ? 'selected' : '' }}>Pengembangan Perangkat Lunak dan Gim</option>
                </select>
            </div>
            <div class="w-full lg:flex-1">
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate ?? '' }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="w-full lg:flex-1">
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Sampai</label>
                <input type="date" name="end_date" value="{{ $endDate ?? '' }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition">Terapkan Filter</button>
                @if(($jurusan ?? '') || ($startDate ?? '') || ($endDate ?? ''))
                    <a href="{{ route('admin.laporan.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- 4 Ringkasan Statistik Laporan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Siswa &amp; Guru</p>
            <h4 class="text-xl font-extrabold text-slate-800 mt-1">{{ $totalSiswa }} Siswa / {{ $totalGuru }} Guru</h4>
            <p class="text-[10px] text-indigo-600 font-semibold mt-1">{{ $siswaSiapSidang ?? 0 }} Siswa Siap Sidang</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Pengajuan Judul TA</p>
            <h4 class="text-xl font-extrabold text-slate-800 mt-1">{{ $totalJudul }} Judul</h4>
            <p class="text-[10px] text-emerald-600 font-semibold mt-1">{{ $judulDisetujui }} Judul Disetujui</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Total Booking</p>
            <h4 class="text-xl font-extrabold text-slate-800 mt-1">{{ $totalBooking }} Sesi</h4>
            <p class="text-[10px] text-slate-500 mt-1">Booking jadwal bimbingan</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Log Bimbingan</p>
            <h4 class="text-xl font-extrabold text-slate-800 mt-1">{{ $totalRiwayat }} Catatan</h4>
            <p class="text-[10px] text-slate-500 mt-1">Aktivitas revisi bimbingan</p>
        </div>
    </div>

    <!-- Tabel Rekapitulasi Data Siswa & Pembimbing -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-800 text-sm">Rekapitulasi Penugasan &amp; Progres Siswa</h3>
            <span class="text-[11px] font-semibold text-slate-500">Total: {{ $siswas->total() }} Siswa</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Siswa &amp; Kelas</th>
                        <th class="p-4">Jurusan</th>
                        <th class="p-4">Guru Pembimbing</th>
                        <th class="p-4">Judul TA Terakhir</th>
                        <th class="p-4 text-center">Bimbingan</th>
                        <th class="p-4">Status Progres</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($siswas as $index => $item)
                        @php
                            $judulTerbaru = isset($judulPerSiswa) ? $judulPerSiswa->get($item->id) : null;
                            $jumlahSesi   = isset($jumlahBimbinganPerSiswa) ? ($jumlahBimbinganPerSiswa[$item->id] ?? 0) : 0;
                            $isSiapSidang = ($item->status_sidang ?? '') === 'siap_sidang'
                                || ($item->is_siap_sidang ?? false)
                                || ($judulTerbaru && $judulTerbaru->status === 'siap_sidang');
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4 text-slate-500 font-medium whitespace-nowrap">{{ $siswas->firstItem() + $index }}</td>
                            <td class="p-4 whitespace-nowrap">
                                <p class="font-bold text-slate-800">{{ $item->name }}</p>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                    <span class="font-mono text-[10px] text-slate-500">{{ $item->nis_nip ?? '-' }}</span>
                                    @if($item->kelas)
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            {{ $item->kelas }}
                                        </span>
                                    @endif
                                    @if($item->jenis_kelamin)
                                        <span class="text-[10px] text-slate-400">• {{ $item->jenis_kelamin }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-4 text-slate-600 whitespace-nowrap">
                                @if($item->jurusan)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 inline-block">
                                        {{ $item->jurusan }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="p-4 font-medium text-slate-700 whitespace-nowrap">
                                {{ $item->pembimbing->name ?? '-' }}
                            </td>
                            <td class="p-4 max-w-xs">
                                @if($judulTerbaru)
                                    <p class="font-semibold text-slate-800 line-clamp-2 break-words">{{ $judulTerbaru->judul }}</p>
                                @else
                                    <span class="text-slate-400 italic">Belum mengajukan judul</span>
                                @endif
                            </td>
                            <td class="p-4 text-center whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-blue-50 text-blue-700">
                                    {{ $jumlahSesi }} Sesi
                                </span>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <div class="flex flex-col items-start gap-1">
                                    @if($item->pembimbing)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Sudah Plotting</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">Belum Plotting</span>
                                    @endif

                                    @if($isSiapSidang)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-700 uppercase">✓ Siap Sidang</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-400">Belum ada data siswa untuk dilaporkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100 print:hidden">
            {{ $siswas->withQueryString()->links() }}
        </div>
    </div>

</div>
@endsection