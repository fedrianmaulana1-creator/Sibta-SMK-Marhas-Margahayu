@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{ openDetailModal: false, selectedLog: null }">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Catatan Revisi &amp; Riwayat Bimbingan</h2>
            <p class="text-xs text-slate-500 mt-1">Monitoring rekam medis bimbingan dan catatan revisi dari guru pembimbing. Klik pada baris tabel untuk melihat rincian lengkap.</p>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center justify-between shadow-xs">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Alert Error -->
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center justify-between shadow-xs">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('admin.riwayat.index') }}" class="flex flex-col lg:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama siswa, NIS, kelas, atau bab..." class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="w-full lg:w-52">
                <select name="jurusan" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Jurusan --</option>
                    <option value="Teknik Mesin & Otomotif" {{ ($jurusan ?? '') == 'Teknik Mesin & Otomotif' ? 'selected' : '' }}>Teknik Mesin &amp; Otomotif</option>
                    <option value="Pengembangan Perangkat Lunak dan Gim" {{ ($jurusan ?? '') == 'Pengembangan Perangkat Lunak dan Gim' ? 'selected' : '' }}>Pengembangan Perangkat Lunak dan Gim</option>
                </select>
            </div>
            <div class="w-full lg:w-44">
                <select name="guru_id" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Guru --</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}" {{ ($guruId ?? '') == $guru->id ? 'selected' : '' }}>{{ $guru->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-full lg:w-44">
                <select name="status" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Status --</option>
                    <option value="ACC Bab" {{ ($status ?? '') == 'ACC Bab' ? 'selected' : '' }}>ACC Bab</option>
                    <option value="Perlu Revisi" {{ ($status ?? '') == 'Perlu Revisi' ? 'selected' : '' }}>Perlu Revisi</option>
                    <option value="Selesai TA" {{ ($status ?? '') == 'Selesai TA' ? 'selected' : '' }}>Selesai TA</option>
                    <option value="sudah_diperbaiki" {{ ($status ?? '') == 'sudah_diperbaiki' ? 'selected' : '' }}>Sudah Diperbaiki</option>
                    <option value="belum_diperbaiki" {{ ($status ?? '') == 'belum_diperbaiki' ? 'selected' : '' }}>Belum Diperbaiki</option>
                </select>
            </div>
            <div class="w-full lg:w-40">
                <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">Filter</button>
                @if(($search ?? '') || ($jurusan ?? '') || ($guruId ?? '') || ($status ?? '') || ($tanggal ?? ''))
                    <a href="{{ route('admin.riwayat.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Monitoring Riwayat Bimbingan Ringkas -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">NIS</th>
                        <th class="p-4">Siswa &amp; Kelas</th>
                        <th class="p-4">Guru Pembimbing</th>
                        <th class="p-4">Bab Bimbingan</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Status Progress &amp; Revisi</th>
                        <th class="p-4 text-center">Aksi Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($logs as $index => $item)
                        <tr @click="openDetailModal = true; selectedLog = {{ json_encode($item) }}" class="hover:bg-slate-50 cursor-pointer transition">
                            <!-- Kolom 1: NIS -->
                            <td class="p-4 text-slate-500 font-mono font-semibold whitespace-nowrap">
                                {{ $item->siswa->nis_nip ?? '-' }}
                            </td>

                            <!-- Kolom 2: Nama Siswa, Kelas & Jurusan -->
                            <td class="p-4 whitespace-nowrap">
                                <p class="font-bold text-slate-800">{{ $item->siswa->name ?? '-' }}</p>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                    @if($item->siswa && $item->siswa->kelas)
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            {{ $item->siswa->kelas }}
                                        </span>
                                    @endif
                                    @if($item->siswa && $item->siswa->jurusan)
                                        <span class="text-[10px] text-slate-500">{{ $item->siswa->jurusan }}</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Kolom 3: Guru Pembimbing -->
                            <td class="p-4 whitespace-nowrap">
                                <p class="font-semibold text-slate-700">{{ $item->guru->name ?? '-' }}</p>
                                @if($item->guru && $item->guru->jurusan)
                                    <p class="text-[10px] text-slate-400 mt-0.5">{{ $item->guru->jurusan }}</p>
                                @endif
                            </td>

                            <!-- Kolom 4: Bab Bimbingan -->
                            <td class="p-4 whitespace-nowrap">
                                <span class="font-bold text-slate-800">{{ $item->bab_bimbingan }}</span>
                            </td>

                            <!-- Kolom 5: Tanggal Bimbingan -->
                            <td class="p-4 text-slate-500 font-mono whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($item->tanggal_bimbingan)->translatedFormat('d M Y') }}
                            </td>

                            <!-- Kolom 6: Status Progress & Tindak Lanjut Revisi -->
                            <td class="p-4 whitespace-nowrap">
                                <div class="flex flex-col items-start gap-1">
                                    @if($item->status_kemajuan == 'ACC Bab')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">ACC Bab</span>
                                    @elseif($item->status_kemajuan == 'Selesai TA')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-700 uppercase">Selesai TA</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">Perlu Revisi</span>
                                    @endif

                                    @if($item->is_diperbaiki_siswa)
                                        <span class="text-[10px] font-bold text-emerald-600 flex items-center gap-1">
                                            ✓ Sudah Diperbaiki
                                        </span>
                                    @elseif(!in_array($item->status_kemajuan, ['ACC Bab', 'Selesai TA']))
                                        <span class="text-[10px] font-semibold text-rose-500 italic">
                                            • Belum Diperbaiki
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Kolom 7: Aksi Darurat Admin -->
                            <td class="p-4 text-center whitespace-nowrap" @click.stop>
                                <form action="{{ route('admin.riwayat.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus catatan riwayat bimbingan ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-[10px] font-bold transition shadow-xs">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-400">Belum ada riwayat bimbingan atau catatan revisi yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-t border-slate-100">
            {{ $logs->withQueryString()->links() }}
        </div>
    </div>

    <!-- MODAL DETAIL RINCIAN RIWAYAT  -->
    <template x-teleport="body">
        <div x-show="openDetailModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-xl w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openDetailModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Detail Rekam Bimbingan</h3>
                    <button @click="openDetailModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                <template x-if="selectedLog">
                    <div class="space-y-4 text-xs">
                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 flex justify-between items-start gap-3">
                            <div>
                                <p class="text-slate-400 font-semibold uppercase text-[10px]">Siswa Bimbingan:</p>
                                <p class="text-slate-800 font-bold text-sm" x-text="selectedLog.siswa ? selectedLog.siswa.name : '-'"></p>
                                <p class="text-slate-500 font-mono mt-0.5">
                                    NIS: <span x-text="selectedLog.siswa ? (selectedLog.siswa.nis_nip || '-') : '-'"></span>
                                    <template x-if="selectedLog.siswa && selectedLog.siswa.kelas">
                                        <span> • Kelas: <strong class="text-slate-700" x-text="selectedLog.siswa.kelas"></strong></span>
                                    </template>
                                    <template x-if="selectedLog.siswa && selectedLog.siswa.jenis_kelamin">
                                        <span> (<span x-text="selectedLog.siswa.jenis_kelamin"></span>)</span>
                                    </template>
                                </p>
                                <template x-if="selectedLog.siswa && selectedLog.siswa.jurusan">
                                    <p class="text-slate-500 mt-0.5">Jurusan: <span class="font-semibold text-slate-700" x-text="selectedLog.siswa.jurusan"></span></p>
                                </template>
                            </div>
                            <div class="flex flex-col items-end gap-1.5 whitespace-nowrap">
                                <template x-if="selectedLog.status_kemajuan == 'ACC Bab'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 uppercase">ACC Bab</span>
                                </template>
                                <template x-if="selectedLog.status_kemajuan == 'Selesai TA'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700 uppercase">Selesai TA</span>
                                </template>
                                <template x-if="!['ACC Bab', 'Selesai TA'].includes(selectedLog.status_kemajuan)">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 uppercase">Perlu Revisi</span>
                                </template>

                                <template x-if="selectedLog.is_diperbaiki_siswa">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">✓ Sudah Diperbaiki</span>
                                </template>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 bg-slate-50 p-3 rounded-xl border border-slate-100">
                            <div>
                                <p class="text-slate-400 font-bold uppercase text-[10px]">Guru Pembimbing:</p>
                                <p class="font-bold text-slate-800 mt-0.5" x-text="selectedLog.guru ? selectedLog.guru.name : '-'"></p>
                            </div>
                            <div>
                                <p class="text-slate-400 font-bold uppercase text-[10px]">Bab &amp; Tanggal Bimbingan:</p>
                                <p class="font-bold text-slate-800 mt-0.5" x-text="selectedLog.bab_bimbingan + ' (' + selectedLog.tanggal_bimbingan + ')'"></p>
                            </div>
                        </div>

                        <div>
                            <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Catatan Evaluasi / Arahan Revisi Guru:</p>
                            <div class="mt-1 p-3.5 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 leading-relaxed whitespace-pre-line max-h-48 overflow-y-auto font-medium break-words" x-text="selectedLog.catatan_revisi || 'Tidak ada catatan revisi.'"></div>
                        </div>

                        <template x-if="selectedLog.is_diperbaiki_siswa">
                            <div>
                                <p class="text-indigo-500 font-bold uppercase tracking-wider text-[10px]">Laporan Perbaikan dari Siswa:</p>
                                <div class="mt-1 p-3.5 bg-indigo-50 rounded-xl border border-indigo-200 text-indigo-900 leading-relaxed whitespace-pre-line max-h-36 overflow-y-auto font-medium break-words" x-text="selectedLog.catatan_perbaikan_siswa || 'Siswa menandai revisi ini telah diperbaiki.'"></div>
                            </div>
                        </template>

                        <div class="pt-3 border-t border-slate-100 flex justify-end">
                            <button type="button" @click="openDetailModal = false" class="px-5 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold hover:bg-slate-900 transition">Tutup</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </template>

</div>
@endsection
