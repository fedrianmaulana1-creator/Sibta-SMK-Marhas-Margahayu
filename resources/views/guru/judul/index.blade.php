@extends('layouts.guru')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{ openReviewModal: false, openDetailModal: false, selectedJudul: null, actionStatus: '' }">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Pengajuan Judul TA</h2>
            <p class="text-xs text-slate-500 mt-1">Tinjau dan berikan keputusan terhadap usulan judul Tugas Akhir siswa bimbingan Anda. Klik pada baris tabel untuk melihat rincian lengkap.</p>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Filter Status & Search Bar -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('guru.judul.index') }}" class="flex flex-col md:flex-row justify-between gap-4 items-center">
            
            <!-- Filter Pills Status -->
            <div class="flex flex-wrap gap-2 items-center w-full md:w-auto">
                <span class="text-xs font-bold text-slate-600 mr-1">Filter Status:</span>
                <a href="{{ route('guru.judul.index', array_merge(request()->except('status', 'page'))) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ !request('status') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Semua</a>
                <a href="{{ route('guru.judul.index', array_merge(request()->except('status', 'page'), ['status' => 'menunggu'])) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') == 'menunggu' ? 'bg-amber-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Menunggu</a>
                <a href="{{ route('guru.judul.index', array_merge(request()->except('status', 'page'), ['status' => 'revisi'])) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ in_array(request('status'), ['revisi', 'perlu_revisi']) ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Perlu Revisi</a>
                <a href="{{ route('guru.judul.index', array_merge(request()->except('status', 'page'), ['status' => 'disetujui'])) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') == 'disetujui' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Disetujui</a>
                <a href="{{ route('guru.judul.index', array_merge(request()->except('status', 'page'), ['status' => 'ditolak'])) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') == 'ditolak' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Ditolak</a>
            </div>

            <!-- Search Bar Input -->
            <div class="flex items-center gap-2 w-full md:w-80">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa, NIS, atau judul..." class="w-full text-xs rounded-xl border-slate-300 focus:border-slate-800 focus:ring-slate-800">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold transition">Cari</button>
                @if(request('search'))
                    <a href="{{ route('guru.judul.index', request()->only('status')) }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition">Reset</a>
                @endif
            </div>

        </form>
    </div>

    <!-- Tabel Pengajuan Judul -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">NIS</th>
                        <th class="p-4">Nama Siswa</th>
                        <th class="p-4">Kelas</th>
                        <th class="p-4">Usulan Judul TA</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($judulList as $item)
                        <tr @click="openDetailModal = true; selectedJudul = {{ json_encode($item) }}" class="hover:bg-slate-50 cursor-pointer transition">
                            <!-- Kolom 1: NIS -->
                            <td class="p-4 text-slate-500 font-mono font-semibold whitespace-nowrap">
                                {{ $item->siswa->nis_nip ?? '-' }}
                            </td>

                            <!-- Kolom 2: Nama Siswa -->
                            <td class="p-4 font-bold text-slate-800 whitespace-nowrap">
                                {{ $item->siswa->name ?? '-' }}
                            </td>

                            <!-- Kolom 3: Kelas -->
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    {{ $item->siswa->kelas ?? '-' }}
                                </span>
                            </td>

                            <!-- Kolom 4: Usulan Judul TA -->
                            <td class="p-4 max-w-md">
                                <p class="font-bold text-slate-800 text-xs line-clamp-1 break-words">{{ $item->judul }}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">Klik baris untuk melihat rincian lengkap</p>
                            </td>

                            <!-- Kolom 5: Status Badge -->
                            <td class="p-4 whitespace-nowrap">
                                @if($item->status == 'disetujui')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">Disetujui</span>
                                @elseif(in_array($item->status, ['revisi', 'perlu_revisi']))
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700 uppercase">Perlu Revisi</span>
                                @elseif($item->status == 'ditolak')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 uppercase">Ditolak</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">Menunggu</span>
                                @endif
                            </td>

                            <!-- Kolom 6: Tombol Keputusan -->
                            <td class="p-4 text-center whitespace-nowrap" @click.stop>
                                <button 
                                    @click="openReviewModal = true; selectedJudul = {{ json_encode($item) }}; actionStatus = '{{ $item->status }}'"
                                    class="px-3.5 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-[11px] font-bold transition shadow-xs">
                                    Tinjau Judul
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                Belum ada pengajuan judul TA dari siswa bimbingan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100">
            {{ $judulList->withQueryString()->links() }}
        </div>
    </div>

    <!-- 1. MODAL DETAIL RINCIAN -->
    <template x-teleport="body">
        <div x-show="openDetailModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-xl w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openDetailModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Detail Pengajuan Judul TA</h3>
                    <button @click="openDetailModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                <template x-if="selectedJudul">
                    <div class="space-y-4 text-xs">
                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 flex justify-between items-center">
                            <div>
                                <p class="text-slate-400 font-semibold uppercase text-[10px]">Siswa Pengaju:</p>
                                <p class="text-slate-800 font-bold text-sm" x-text="selectedJudul.siswa ? selectedJudul.siswa.name : '-'"></p>
                                <p class="text-slate-500 font-mono mt-0.5">
                                    NIS: <span x-text="selectedJudul.siswa ? selectedJudul.siswa.nis_nip : '-'"></span>
                                    &bull;
                                    <span class="font-sans font-bold text-indigo-600" x-text="selectedJudul.siswa && selectedJudul.siswa.kelas ? selectedJudul.siswa.kelas : 'Kelas -'"></span>
                                </p>
                            </div>
                            <div>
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
                            <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Deskripsi & Latar Belakang Lengkap:</p>
                            <div class="mt-1 p-3 bg-slate-50 rounded-xl border border-slate-100 text-slate-700 leading-relaxed whitespace-pre-line max-h-48 overflow-y-auto break-words break-all" x-text="selectedJudul.deskripsi || 'Tidak ada deskripsi.'"></div>
                        </div>

                        <template x-if="selectedJudul.catatan_pembimbing">
                            <div>
                                <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Catatan / Arahan Guru Pembimbing:</p>
                                <div class="mt-1 p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 leading-relaxed whitespace-pre-line max-h-36 overflow-y-auto font-medium break-words break-all" x-text="selectedJudul.catatan_pembimbing"></div>
                            </div>
                        </template>

                        <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                            <button type="button" @click="openDetailModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Tutup</button>
                            <button type="button" @click="openDetailModal = false; openReviewModal = true; actionStatus = selectedJudul.status" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold transition">Tinjau & Ubah Status</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </template>

    <!-- 2. MODAL FORM TINJAU / REVISI GURU -->
    <template x-teleport="body">
        <div x-show="openReviewModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openReviewModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Form Peninjauan Judul TA</h3>
                    <button @click="openReviewModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                <template x-if="selectedJudul">
                    <form :action="'/guru/judul/' + selectedJudul.id + '/status'" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 text-xs">
                            <p class="text-slate-500 font-semibold">
                                Siswa: <span class="text-slate-800 font-bold" x-text="selectedJudul.siswa ? selectedJudul.siswa.name : '-'"></span>
                                <span class="text-indigo-600 font-bold" x-text="selectedJudul.siswa && selectedJudul.siswa.kelas ? ' (' + selectedJudul.siswa.kelas + ')' : ''"></span>
                            </p>
                            <p class="text-slate-800 font-bold mt-1 line-clamp-2 break-words" x-text="selectedJudul.judul"></p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Keputusan Status <span class="text-rose-500">*</span></label>
                            <select name="status" x-model="actionStatus" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                                <option value="disetujui">Setujui Judul</option>
                                <option value="revisi">Minta Perbaikan / Revisi Judul</option>
                                <option value="ditolak">Tolak Judul</option>
                            </select>
                        </div>

                        <div x-data="{ note: selectedJudul.catatan_pembimbing || '' }">
                            <div class="flex justify-between items-center mb-1.5">
                                <label class="block text-xs font-semibold text-slate-700">Catatan Pembimbing <span class="text-rose-500">*</span></label>
                                <span class="text-[10px] text-slate-400" x-text="note.length + '/500 karakter'"></span>
                            </div>
                            <textarea 
                                name="catatan_pembimbing" 
                                x-model="note" 
                                maxlength="500"
                                rows="4" 
                                placeholder="Tuliskan poin-poin arahan revisi yang jelas dan terstruktur..." 
                                class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" 
                                required></textarea>
                            <p class="text-[10px] text-slate-400 mt-1">Gunakan poin singkat agar mudah dipahami oleh siswa bimbingan.</p>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                            <button type="button" @click="openReviewModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md transition">Simpan Keputusan</button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </template>

</div>
@endsection