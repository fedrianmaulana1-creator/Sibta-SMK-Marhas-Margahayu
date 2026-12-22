@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{ openEditModal: false, openDetailModal: false, selectedJudul: null }">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Data Judul Tugas Akhir</h2>
            <p class="text-xs text-slate-500 mt-1">Monitoring pengajuan judul TA seluruh siswa beserta status persetujuan guru pembimbing. Klik pada baris tabel untuk melihat rincian lengkap.</p>
        </div>
    </div>

    <!-- Alert Notifikasi Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Alert Notifikasi Error -->
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center justify-between">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('admin.judul.index') }}" class="flex flex-col lg:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul TA, nama siswa, NIS, atau kelas..." class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="w-full lg:w-56">
                <select name="jurusan" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Jurusan --</option>
                    <option value="Teknik Mesin & Otomotif" {{ ($jurusan ?? '') == 'Teknik Mesin & Otomotif' ? 'selected' : '' }}>Teknik Mesin &amp; Otomotif</option>
                    <option value="Pengembangan Perangkat Lunak dan Gim" {{ ($jurusan ?? '') == 'Pengembangan Perangkat Lunak dan Gim' ? 'selected' : '' }}>Pengembangan Perangkat Lunak dan Gim</option>
                </select>
            </div>
            <div class="w-full lg:w-48">
                <select name="guru_id" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Pembimbing --</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}" {{ $guruId == $guru->id ? 'selected' : '' }}>{{ $guru->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-full lg:w-40">
                <select name="status" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Status --</option>
                    <option value="menunggu" {{ $status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="revisi" {{ in_array($status, ['revisi', 'perlu_revisi']) ? 'selected' : '' }}>Perlu Revisi</option>
                    <option value="disetujui" {{ $status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ $status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">Filter</button>
                <a href="{{ route('admin.judul.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center justify-center">Reset</a>
            </div>
        </form>
    </div>

    <!-- Tabel Monitoring Judul TA -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">NIS</th>
                        <th class="p-4">Siswa &amp; Kelas</th>
                        <th class="p-4">Usulan Judul TA</th>
                        <th class="p-4">Guru Pembimbing</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($judulTas as $index => $item)
                        <tr @click="openDetailModal = true; selectedJudul = {{ json_encode($item) }}" class="hover:bg-slate-50 cursor-pointer transition">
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

                            <!-- Kolom 3: Usulan Judul TA -->
                            <td class="p-4 max-w-md">
                                <p class="font-bold text-slate-800 text-xs line-clamp-1 break-words">{{ $item->judul }}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">Klik baris untuk melihat rincian lengkap</p>
                            </td>

                            <!-- Kolom 4: Guru Pembimbing -->
                            <td class="p-4 font-medium text-slate-700 whitespace-nowrap">
                                {{ $item->guru->name ?? 'Belum Diplotting' }}
                            </td>

                            <!-- Kolom 5: Status Badge -->
                            <td class="p-4 whitespace-nowrap">
                                @if($item->status == 'siap_sidang')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-700 uppercase">Siap Sidang</span>
                                @elseif($item->status == 'disetujui')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">Disetujui</span>
                                @elseif(in_array($item->status, ['revisi', 'perlu_revisi']))
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700 uppercase">Perlu Revisi</span>
                                @elseif($item->status == 'ditolak')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 uppercase">Ditolak</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">Menunggu</span>
                                @endif
                            </td>

                            <!-- Kolom 6: Aksi Admin  -->
                            <td class="p-4 text-center whitespace-nowrap" @click.stop>
                                <div class="flex items-center justify-center gap-1.5">
                                    <button 
                                        @click="openEditModal = true; selectedJudul = {{ json_encode($item) }}"
                                        class="px-2.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-[10px] font-bold transition shadow-xs">
                                        Edit
                                    </button>

                                    <form action="{{ route('admin.judul.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengajuan judul ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-[10px] font-bold transition shadow-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">Belum ada pengajuan judul tugas akhir dari siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-t border-slate-100">
            {{ $judulTas->withQueryString()->links() }}
        </div>
    </div>

    <!-- 1. MODAL DETAIL RINCIAN ADMIN  -->
    <template x-teleport="body">
        <div x-show="openDetailModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-xl w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openDetailModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Detail Pengajuan Judul TA</h3>
                    <button @click="openDetailModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                <template x-if="selectedJudul">
                    <div class="space-y-4 text-xs">
                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 flex justify-between items-start gap-3">
                            <div>
                                <p class="text-slate-400 font-semibold uppercase text-[10px]">Siswa Pengaju:</p>
                                <p class="text-slate-800 font-bold text-sm" x-text="selectedJudul.siswa ? selectedJudul.siswa.name : '-'"></p>
                                <p class="text-slate-500 font-mono mt-0.5">
                                    NIS: <span x-text="selectedJudul.siswa ? (selectedJudul.siswa.nis_nip || '-') : '-'"></span>
                                    <template x-if="selectedJudul.siswa && selectedJudul.siswa.kelas">
                                        <span> • Kelas: <strong class="text-slate-700" x-text="selectedJudul.siswa.kelas"></strong></span>
                                    </template>
                                    <template x-if="selectedJudul.siswa && selectedJudul.siswa.jenis_kelamin">
                                        <span> (<span x-text="selectedJudul.siswa.jenis_kelamin"></span>)</span>
                                    </template>
                                </p>
                                <template x-if="selectedJudul.siswa && selectedJudul.siswa.jurusan">
                                    <p class="text-slate-500 mt-0.5">Jurusan: <span class="font-semibold text-slate-700" x-text="selectedJudul.siswa.jurusan"></span></p>
                                </template>
                                <p class="text-slate-500 mt-1">Pembimbing: <span class="font-semibold text-slate-700" x-text="selectedJudul.guru ? selectedJudul.guru.name : 'Belum Diplotting'"></span></p>
                            </div>
                            <div class="whitespace-nowrap">
                                <template x-if="selectedJudul.status == 'siap_sidang'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 uppercase">Siap Sidang</span>
                                </template>
                                <template x-if="selectedJudul.status == 'disetujui'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 uppercase">Disetujui</span>
                                </template>
                                <template x-if="['revisi', 'perlu_revisi'].includes(selectedJudul.status)">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 uppercase">Perlu Revisi</span>
                                </template>
                                <template x-if="selectedJudul.status == 'ditolak'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 uppercase">Ditolak</span>
                                </template>
                                <template x-if="selectedJudul.status == 'menunggu'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 uppercase">Menunggu</span>
                                </template>
                            </div>
                        </div>

                        <div>
                            <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Judul Tugas Akhir:</p>
                            <h4 class="font-bold text-slate-800 text-sm mt-1 leading-snug break-words" x-text="selectedJudul.judul"></h4>
                        </div>

                        <div>
                            <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Deskripsi &amp; Latar Belakang Lengkap:</p>
                            <div class="mt-1 p-3 bg-slate-50 rounded-xl border border-slate-100 text-slate-700 leading-relaxed whitespace-pre-line max-h-48 overflow-y-auto break-words" x-text="selectedJudul.deskripsi || 'Tidak ada deskripsi.'"></div>
                        </div>

                        <template x-if="selectedJudul.catatan_pembimbing">
                            <div>
                                <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Catatan / Evaluasi Pembimbing:</p>
                                <div class="mt-1 p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 leading-relaxed whitespace-pre-line max-h-36 overflow-y-auto font-medium break-words" x-text="selectedJudul.catatan_pembimbing"></div>
                            </div>
                        </template>

                        <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                            <button type="button" @click="openDetailModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Tutup</button>
                            <button type="button" @click="openDetailModal = false; openEditModal = true" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-bold transition shadow-xs">Edit Data Ini</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </template>

    <!-- 2. MODAL EDIT JUDUL ADMIN  -->
    <template x-teleport="body">
        <div x-show="openEditModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openEditModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Edit Judul TA (Pengelola Admin)</h3>
                    <button @click="openEditModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                <template x-if="selectedJudul">
                    <form :action="'/admin/judul/' + selectedJudul.id" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Tugas Akhir <span class="text-rose-500">*</span></label>
                            <input type="text" name="judul" x-model="selectedJudul.judul" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi &amp; Latar Belakang <span class="text-rose-500">*</span></label>
                            <textarea name="deskripsi" x-model="selectedJudul.deskripsi" rows="3" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Status Keputusan <span class="text-rose-500">*</span></label>
                            <select name="status" x-model="selectedJudul.status" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="menunggu">Menunggu</option>
                                <option value="revisi">Perlu Revisi</option>
                                <option value="disetujui">Disetujui</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                            <p class="text-[10px] text-slate-400 mt-1">Status Siap Sidang ditetapkan melalui verifikasi BAB 1–5 oleh Guru Pembimbing.</p>
                        </div>

                        <div x-data="{ note: selectedJudul.catatan_pembimbing || '' }">
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-xs font-semibold text-slate-700">Catatan Pembimbing / Admin</label>
                                <span class="text-[10px] text-slate-400" x-text="note.length + '/1000 karakter'"></span>
                            </div>
                            <textarea name="catatan_pembimbing" x-model="note" maxlength="1000" rows="3" placeholder="Tuliskan catatan evaluasi jika ada..." class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"></textarea>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                            <button type="button" @click="openEditModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md transition">Simpan Perubahan</button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </template>

</div>
@endsection
