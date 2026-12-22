@extends('layouts.siswa')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{ openDetailModal: false, selectedLog: null }">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Catatan Revisi & Log Progress</h2>
            <p class="text-xs text-slate-500 mt-1">Klik pada baris tabel untuk membaca arahan lengkap guru dan menandai revisi yang sudah diperbaiki.</p>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter Berdasarkan BAB -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('siswa.revisi.index') }}" class="flex flex-col sm:flex-row gap-3 items-center">
            <div class="w-full sm:w-72">
                <select name="bab" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua BAB / Topik --</option>
                    <option value="Judul & Proposal" {{ request('bab') == 'Judul & Proposal' ? 'selected' : '' }}>Judul & Proposal</option>
                    <option value="BAB 1 Pendahuluan" {{ request('bab') == 'BAB 1 Pendahuluan' ? 'selected' : '' }}>BAB 1 Pendahuluan</option>
                    <option value="BAB 2 Landasan Teori" {{ request('bab') == 'BAB 2 Landasan Teori' ? 'selected' : '' }}>BAB 2 Landasan Teori</option>
                    <option value="BAB 3 Perancangan/Metode" {{ request('bab') == 'BAB 3 Perancangan/Metode' ? 'selected' : '' }}>BAB 3 Perancangan/Metode</option>
                    <option value="BAB 4 Hasil & Pembahasan" {{ request('bab') == 'BAB 4 Hasil & Pembahasan' ? 'selected' : '' }}>BAB 4 Hasil & Pembahasan</option>
                    <option value="BAB 5 Penutup & Kesimpulan" {{ request('bab') == 'BAB 5 Penutup & Kesimpulan' ? 'selected' : '' }}>BAB 5 Penutup & Kesimpulan</option>
                    <option value="Sidang / Final TA" {{ request('bab') == 'Sidang / Final TA' ? 'selected' : '' }}>Sidang / Final TA</option>
                </select>
            </div>
            <div class="flex gap-2 w-full sm:w-auto">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">Filter</button>
                @if(request('bab'))
                    <a href="{{ route('siswa.revisi.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Riwayat Catatan Bimbingan  -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-base text-slate-800">Daftar Log Bimbingan</h3>
            <span class="text-[11px] text-slate-400">Klik baris untuk melihat catatan & konfirmasi perbaikan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">Tanggal Bimbingan</th>
                        <th class="p-4">BAB / Topik</th>
                        <th class="p-4">Status Kemajuan</th>
                        <th class="p-4">Status Perbaikan Siswa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($revisiList as $log)
                        <tr @click="openDetailModal = true; selectedLog = {{ json_encode($log) }}" class="hover:bg-slate-50/80 cursor-pointer transition">
                            <!-- Kolom 1: Tanggal -->
                            <td class="p-4 font-mono font-medium text-slate-700 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($log->tanggal_bimbingan)->translatedFormat('d M Y') }}
                            </td>

                            <!-- Kolom 2: BAB / Topik -->
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-100 font-bold rounded-lg text-[10px]">
                                    {{ $log->bab_bimbingan }}
                                </span>
                            </td>

                            <!-- Kolom 3: Status Kemajuan -->
                            <td class="p-4 whitespace-nowrap">
                                @if($log->status_kemajuan == 'ACC Bab')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">ACC Bab</span>
                                @elseif($log->status_kemajuan == 'Selesai TA')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-100 text-purple-700 uppercase">Selesai TA</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">Perlu Revisi</span>
                                @endif
                            </td>

                            <!-- Kolom 4: Status Perbaikan Siswa -->
                            <td class="p-4 whitespace-nowrap">
                                @if($log->status_kemajuan != 'Perlu Revisi')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-700">
                                        &check; Lolos Tahap Ini
                                    </span>
                                @elseif($log->is_diperbaiki_siswa)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                                        Sudah Diperbaiki (Menunggu Cek Guru)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Belum Dikonfirmasi &bull; Klik untuk rincian
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-slate-400">
                                Belum ada catatan revisi atau hasil bimbingan yang dicatat oleh Guru Pembimbing.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100">
            {{ $revisiList->withQueryString()->links() }}
        </div>
    </div>

    <!-- MODAL DETAIL CATATAN REVISI & KONFIRMASI PERBAIKAN -->
    <template x-teleport="body">
        <div x-show="openDetailModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-xl w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openDetailModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Rincian Catatan Bimbingan</h3>
                    <button @click="openDetailModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                <template x-if="selectedLog">
                    <div class="space-y-4 text-xs">
                        <!-- Info BAB & Status -->
                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 flex justify-between items-center">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-slate-400">Materi / BAB</p>
                                <p class="font-bold text-slate-800 text-sm mt-0.5" x-text="selectedLog.bab_bimbingan"></p>
                                <p class="text-slate-500 font-mono mt-0.5" x-text="'Tanggal: ' + selectedLog.tanggal_bimbingan"></p>
                            </div>
                            <div>
                                <template x-if="selectedLog.status_kemajuan == 'ACC Bab'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 uppercase">ACC Bab</span>
                                </template>
                                <template x-if="selectedLog.status_kemajuan == 'Selesai TA'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700 uppercase">Selesai TA</span>
                                </template>
                                <template x-if="selectedLog.status_kemajuan == 'Perlu Revisi'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 uppercase">Perlu Revisi</span>
                                </template>
                            </div>
                        </div>

                        <!-- Isi Catatan Revisi Guru -->
                        <div>
                            <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Catatan Revisi & Arahan Guru Pembimbing:</p>
                            <div class="mt-1 p-3.5 bg-amber-50/70 rounded-xl border border-amber-200/80 text-slate-800 leading-relaxed whitespace-pre-line max-h-48 overflow-y-auto break-words" x-text="selectedLog.catatan_revisi"></div>
                        </div>

                        <!-- Jika Sudah Dikonfirmasi Siswa -->
                        <template x-if="selectedLog.is_diperbaiki_siswa">
                            <div class="p-3.5 rounded-xl bg-indigo-50 border border-indigo-200 space-y-1">
                                <p class="text-[10px] font-extrabold uppercase text-indigo-700">Laporan Perbaikan Anda (Terkirim ke Guru)</p>
                                <p class="text-slate-700 leading-relaxed whitespace-pre-line" x-text="selectedLog.catatan_perbaikan_siswa || 'Siswa menandai revisi ini telah diperbaiki.'"></p>
                            </div>
                        </template>

                        <!-- Form Konfirmasi Jika Status Masih "Perlu Revisi" -->
                        <template x-if="selectedLog.status_kemajuan == 'Perlu Revisi'">
                            <form :action="'/siswa/revisi/' + selectedLog.id + '/konfirmasi-perbaikan'" method="POST" class="pt-3 border-t border-slate-100 space-y-3">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                                        <span x-text="selectedLog.is_diperbaiki_siswa ? 'Perbarui Catatan Perbaikan (Opsional)' : 'Keterangan Perbaikan yang Sudah Dilakukan (Opsional)'"></span>
                                    </label>
                                    <textarea name="catatan_perbaikan_siswa" rows="2" maxlength="500"
                                              :value="selectedLog.catatan_perbaikan_siswa || ''"
                                              placeholder="Contoh: Sudah diperbaiki pada halaman 14-18 sesuai arahan Bapak/Ibu..."
                                              class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"></textarea>
                                </div>

                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="openDetailModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Tutup</button>
                                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md transition">
                                        &check; Konfirmasi Sudah Diperbaiki
                                    </button>
                                </div>
                            </form>
                        </template>

                        <template x-if="selectedLog.status_kemajuan != 'Perlu Revisi'">
                            <div class="pt-3 border-t border-slate-100 flex justify-end">
                                <button type="button" @click="openDetailModal = false" class="px-5 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold hover:bg-slate-900 transition">Tutup</button>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </template>

</div>
@endsection