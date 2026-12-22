@extends('layouts.guru')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{
    openModal: {{ request()->boolean('open_modal') ? 'true' : 'false' }},
    openDetailModal: false,
    selectedLog: null,
    editStatus: 'ACC Bab',
    editCatatan: ''
}">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Catatan Revisi & Riwayat Bimbingan</h2>
            <p class="text-xs text-slate-500 mt-1">Klik baris siswa untuk membaca catatan revisi lengkap, melihat laporan perbaikan siswa, dan memperbarui status ACC BAB.</p>
        </div>
        <button @click="openModal = true" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md shadow-emerald-600/20 transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Catatan Bimbingan
        </button>
    </div>

    <!-- Alert Status -->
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

    <!-- Notifikasi Laporan Perbaikan dari Siswa -->
    @if(isset($jumlahPerbaikanBaru) && $jumlahPerbaikanBaru > 0)
        <div class="bg-indigo-50 border border-indigo-200 text-indigo-800 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full bg-indigo-600 shrink-0 animate-pulse"></span>
            <span>Ada <strong>{{ $jumlahPerbaikanBaru }} catatan revisi</strong> yang telah dikonfirmasi selesai diperbaiki oleh siswa. Klik baris terkait untuk meninjau & memberi ACC.</span>
        </div>
    @endif

    <!-- Filter berdasarkan Siswa -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('guru.riwayat.index') }}" class="flex flex-col sm:flex-row gap-3 items-center">
            <div class="w-full sm:w-80">
                <select name="siswa_id" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">-- Semua Siswa Bimbingan --</option>
                    @foreach($siswaList as $siswa)
                        <option value="{{ $siswa->id }}" {{ request('siswa_id') == $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->name }} - {{ $siswa->kelas ?? ($siswa->jurusan ?? '-') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 w-full sm:w-auto">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">Filter</button>
                @if(request('siswa_id'))
                    <a href="{{ route('guru.riwayat.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Riwayat Log Bimbingan -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-base text-slate-800">Daftar Log Bimbingan</h3>
            <span class="text-[11px] text-slate-400">Klik baris untuk membaca catatan & verifikasi perbaikan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Nama Siswa</th>
                        <th class="p-4">Kelas</th>
                        <th class="p-4">Jenis Kelamin</th>
                        <th class="p-4">BAB / Topik</th>
                        <th class="p-4">Status Kemajuan</th>
                        <th class="p-4">Respon Siswa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($riwayatList as $log)
                        <tr @click="
                                selectedLog = {{ json_encode($log) }};
                                editStatus = '{{ $log->status_kemajuan == 'Perlu Revisi' && $log->is_diperbaiki_siswa ? 'ACC Bab' : $log->status_kemajuan }}';
                                editCatatan = {{ json_encode($log->catatan_revisi) }};
                                openDetailModal = true;
                            "
                            class="hover:bg-slate-50/80 cursor-pointer transition {{ $log->status_kemajuan == 'Perlu Revisi' && $log->is_diperbaiki_siswa ? 'bg-indigo-50/30' : '' }}">
                            
                            <td class="p-4 font-mono font-medium text-slate-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($log->tanggal_bimbingan)->translatedFormat('d M Y') }}
                            </td>

                            <td class="p-4 font-bold text-slate-800 whitespace-nowrap">
                                {{ $log->siswa->name }}
                                <p class="text-[10px] text-slate-400 font-normal font-mono mt-0.5">{{ $log->siswa->nis_nip ?? '-' }}</p>
                            </td>

                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    {{ $log->siswa->kelas ?? '-' }}
                                </span>
                            </td>

                            <td class="p-4 whitespace-nowrap text-slate-600 font-medium">
                                {{ $log->siswa->jenis_kelamin ?? '-' }}
                            </td>

                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-700 font-bold rounded-lg text-[10px]">
                                    {{ $log->bab_bimbingan }}
                                </span>
                            </td>

                            <td class="p-4 whitespace-nowrap">
                                @if($log->status_kemajuan == 'ACC Bab')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">ACC Bab</span>
                                @elseif($log->status_kemajuan == 'Selesai TA')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-100 text-purple-700 uppercase">Selesai TA</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">Perlu Revisi</span>
                                @endif
                            </td>

                            <td class="p-4 whitespace-nowrap">
                                @if($log->status_kemajuan != 'Perlu Revisi')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-700">
                                        &check; Tuntas
                                    </span>
                                @elseif($log->is_diperbaiki_siswa)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-indigo-100 text-indigo-700 border border-indigo-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                                        Sudah Diperbaiki
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-slate-100 text-slate-500">
                                        Belum Diperbaiki
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-400">
                                Belum ada riwayat bimbingan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100">
            {{ $riwayatList->withQueryString()->links() }}
        </div>
    </div>

    <!-- 1. MODAL DETAIL CATATAN & VERIFIKASI -->
    <template x-teleport="body">
        <div x-show="openDetailModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openDetailModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Detail Catatan & Verifikasi Bimbingan</h3>
                    <button @click="openDetailModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                <template x-if="selectedLog">
                    <div class="space-y-4 text-xs">
                        <form :action="'/guru/riwayat/' + selectedLog.id + '/verifikasi'" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 space-y-1.5">
                                <p class="text-slate-500 font-semibold">
                                    Siswa: <span class="text-slate-800 font-bold" x-text="selectedLog.siswa ? selectedLog.siswa.name : '-'"></span>
                                    <span class="text-slate-400 font-mono" x-text="selectedLog.siswa ? '(' + (selectedLog.siswa.nis_nip || '-') + ')' : ''"></span>
                                </p>
                                <div class="grid grid-cols-2 gap-2 pt-0.5">
                                    <p class="text-slate-500 font-semibold">Kelas: <span class="text-indigo-700 font-bold" x-text="selectedLog.siswa && selectedLog.siswa.kelas ? selectedLog.siswa.kelas : '-'"></span></p>
                                    <p class="text-slate-500 font-semibold">Jenis Kelamin: <span class="text-slate-800 font-bold" x-text="selectedLog.siswa && selectedLog.siswa.jenis_kelamin ? selectedLog.siswa.jenis_kelamin : '-'"></span></p>
                                </div>
                                <p class="text-slate-500 font-semibold pt-1 border-t border-slate-200/70">
                                    Materi: <span class="text-slate-800 font-bold" x-text="selectedLog.bab_bimbingan"></span>
                                    &bull; <span class="font-mono" x-text="selectedLog.tanggal_bimbingan"></span>
                                </p>
                            </div>

                            <template x-if="selectedLog.is_diperbaiki_siswa">
                                <div class="p-3.5 rounded-xl bg-indigo-50 border border-indigo-200 space-y-1">
                                    <p class="text-[10px] font-extrabold uppercase text-indigo-700">Laporan Perbaikan dari Siswa</p>
                                    <p class="text-slate-700 leading-relaxed whitespace-pre-line break-words" x-text="selectedLog.catatan_perbaikan_siswa || 'Siswa menandai revisi ini telah diperbaiki.'"></p>
                                </div>
                            </template>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Keputusan Status Kemajuan <span class="text-rose-500">*</span></label>
                                <select name="status_kemajuan" x-model="editStatus" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                                    <option value="ACC Bab">ACC Bab Ini</option>
                                    <option value="Perlu Revisi">Perlu Revisi Lanjutan</option>
                                    <template x-if="selectedLog.bab_bimbingan === 'BAB 5 Penutup & Kesimpulan'">
                                        <option value="Selesai TA">Selesai Seluruh TA (Siap Sidang)</option>
                                    </template>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Revisi / Evaluasi Guru <span class="text-rose-500">*</span></label>
                                <textarea name="catatan_revisi" x-model="editCatatan" rows="4" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required></textarea>
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                <button type="button"
                                        @click="if(confirm('Yakin ingin menghapus catatan revisi ini secara permanen?')) { $refs.deleteForm.submit(); }"
                                        class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Hapus
                                </button>

                                <div class="flex items-center gap-2">
                                    <button type="button" @click="openDetailModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Tutup</button>
                                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md transition">Simpan Keputusan</button>
                                </div>
                            </div>
                        </form>

                        <form x-ref="deleteForm" :action="'/guru/riwayat/' + selectedLog.id" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </template>
            </div>
        </div>
    </template>

    <!-- 2. MODAL FORM TAMBAH CATATAN BIMBINGAN BARU -->
    <template x-teleport="body">
        <div x-show="openModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Catat Hasil Bimbingan Baru</h3>
                    <button @click="openModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                <form action="{{ route('guru.riwayat.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Siswa Bimbingan <span class="text-rose-500">*</span></label>
                        <select name="siswa_id" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswaList as $siswa)
                                <option value="{{ $siswa->id }}" {{ request('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->name }} - {{ $siswa->kelas ?? ($siswa->jurusan ?? '-') }} ({{ $siswa->jenis_kelamin ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Bimbingan <span class="text-rose-500">*</span></label>
                            <input type="date" name="tanggal_bimbingan" value="{{ request('tanggal', date('Y-m-d')) }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Materi / BAB <span class="text-rose-500">*</span></label>
                            <select name="bab_bimbingan" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                                <option value="BAB 1 Pendahuluan">BAB 1 Pendahuluan</option>
                                <option value="BAB 2 Landasan Teori">BAB 2 Landasan Teori</option>
                                <option value="BAB 3 Perancangan/Metode">BAB 3 Perancangan/Metode</option>
                                <option value="BAB 4 Hasil & Pembahasan">BAB 4 Hasil & Pembahasan</option>
                                <option value="BAB 5 Penutup & Kesimpulan">BAB 5 Penutup & Kesimpulan</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status Kemajuan BAB <span class="text-rose-500">*</span></label>
                        <select name="status_kemajuan" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                            <option value="Perlu Revisi">Perlu Revisi</option>
                            <option value="ACC Bab">ACC Bab Ini</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Revisi & Arahan Guru <span class="text-rose-500">*</span></label>
                        <textarea name="catatan_revisi" rows="4" placeholder="Tuliskan poin-poin revisi atau hal yang wajib diperbaiki oleh siswa..." class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required>{{ request('catatan_awal') }}</textarea>
                    </div>
                
                    <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                        <button type="button" @click="openModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md transition">Simpan Catatan</button>
                    </div>
                </form>
            </div>
        </div>
    </template>

</div>
@endsection
