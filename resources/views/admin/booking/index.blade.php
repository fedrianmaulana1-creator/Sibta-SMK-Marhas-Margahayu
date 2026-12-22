@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto"
     x-data="{
        showNoteModal: false,
        modalTitle: '',
        modalSubtitle: '',
        modalNote: '',
        modalRejection: '',
        openNote(siswa, jadwal, note, rejection = '') {
            this.modalTitle = siswa;
            this.modalSubtitle = jadwal;
            this.modalNote = note || 'Tidak ada catatan atau topik dari siswa.';
            this.modalRejection = rejection || '';
            this.showNoteModal = true;
        }
     }">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Monitoring Persetujuan Booking</h2>
            <p class="text-xs text-slate-500 mt-1">Pantau seluruh status pengajuan jadwal bimbingan siswa kepada guru pembimbing.</p>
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
        <form method="GET" action="{{ route('admin.booking.index') }}" class="flex flex-col lg:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama siswa, NIS, kelas, atau topik..." class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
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
                    <option value="">-- Semua Guru --</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}" {{ ($guruId ?? '') == $guru->id ? 'selected' : '' }}>{{ $guru->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-full lg:w-40">
                <select name="status" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Status --</option>
                    <option value="menunggu" {{ ($status ?? '') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="disetujui" {{ ($status ?? '') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ ($status ?? '') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl">Filter</button>
                @if(($search ?? '') || ($jurusan ?? '') || ($guruId ?? '') || ($status ?? ''))
                    <a href="{{ route('admin.booking.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Monitoring Booking -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Siswa Pengaju</th>
                        <th class="p-4">Guru Pembimbing</th>
                        <th class="p-4">Jadwal Bimbingan</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($bookings as $index => $item)
                        @php
                            $catatanText = $item->catatan_siswa ?? $item->topik ?? '';
                            $alasanTolak = $item->alasan_penolakan ?? '';
                            $jadwalLabel = $item->schedule
                                ? \Carbon\Carbon::parse($item->schedule->tanggal)->translatedFormat('d M Y') . ' (' . $item->schedule->jam_mulai . ' - ' . $item->schedule->jam_selesai . ' WIB)'
                                : '-';
                        @endphp
                        <tr class="hover:bg-slate-50/80">
                            <td class="p-4 text-slate-500 font-medium whitespace-nowrap">{{ $bookings->firstItem() + $index }}</td>
                            <td class="p-4 whitespace-nowrap">
                                <p class="font-bold text-slate-800">{{ $item->siswa->name ?? '-' }}</p>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                    <span class="font-mono text-[10px] text-slate-400">NIS: {{ $item->siswa->nis_nip ?? '-' }}</span>
                                    @if($item->siswa && $item->siswa->kelas)
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            {{ $item->siswa->kelas }}
                                        </span>
                                    @endif
                                </div>
                                @if($item->siswa && $item->siswa->jurusan)
                                    <p class="text-[10px] text-slate-500 mt-0.5">{{ $item->siswa->jurusan }}</p>
                                @endif
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <p class="font-semibold text-slate-700">{{ $item->schedule->guru->name ?? '-' }}</p>
                                @if($item->schedule && $item->schedule->guru && $item->schedule->guru->jurusan)
                                    <p class="text-[10px] text-slate-400 mt-0.5">{{ $item->schedule->guru->jurusan }}</p>
                                @endif
                            </td>
                            <td class="p-4 font-mono text-slate-600 whitespace-nowrap">
                                @if($item->schedule)
                                    {{ \Carbon\Carbon::parse($item->schedule->tanggal)->translatedFormat('d M Y') }}<br>
                                    <span class="text-slate-400 text-[11px]">{{ $item->schedule->jam_mulai }} - {{ $item->schedule->jam_selesai }} WIB</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                @if($item->status == 'menunggu')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">Menunggu Persetujuan</span>
                                @elseif($item->status == 'disetujui')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Disetujui</span>
                                @elseif($item->status == 'selesai')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">Selesai</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">Ditolak</span>
                                @endif
                            </td>
                            <td class="p-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-2">
                                    <button type="button"
                                        data-siswa="{{ $item->siswa->name ?? 'Siswa' }}"
                                        data-jadwal="{{ $jadwalLabel }}"
                                        data-note="{{ $catatanText }}"
                                        data-rejection="{{ $alasanTolak }}"
                                        @click="openNote($el.dataset.siswa, $el.dataset.jadwal, $el.dataset.note, $el.dataset.rejection)"
                                        class="px-2.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-xl text-[10px] font-bold">
                                        Lihat Catatan
                                    </button>

                                    <form action="{{ route('admin.booking.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data booking bimbingan ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-[10px] font-bold shadow-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">Belum ada pengajuan booking bimbingan yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-t border-slate-100">
            {{ $bookings->withQueryString()->links() }}
        </div>
    </div>

<!-- Modal Detail Catatan & Topik Siswa -->
    <template x-teleport="body">
        <div x-show="showNoteModal"
             x-cloak
             @keydown.escape.window="showNoteModal = false"
             style="margin-top: 0px;"
             class="fixed inset-0 z-50 !mt-0 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
            <div @click.outside="showNoteModal = false"
                 style="max-width: 32rem;"
                 class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full overflow-hidden">
                
                <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-4 bg-slate-50">
                    <div class="min-w-0">
                        <h3 class="font-bold text-slate-800 text-sm break-words" x-text="'Catatan / Topik — ' + modalTitle"></h3>
                        <p class="text-[11px] text-slate-500 mt-0.5 font-mono" x-text="modalSubtitle"></p>
                    </div>
                    <button type="button" @click="showNoteModal = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-6 space-y-4 text-xs">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Catatan / Topik Siswa</p>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-relaxed whitespace-pre-line break-words [overflow-wrap:anywhere] max-h-60 overflow-y-auto" x-text="modalNote"></div>
                    </div>

                    <div x-show="modalRejection !== ''" class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-rose-500 mb-1.5">Alasan Penolakan</p>
                        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 leading-relaxed whitespace-pre-line break-words [overflow-wrap:anywhere] max-h-48 overflow-y-auto" x-text="modalRejection"></div>
                    </div>
                </div>

                <div class="px-6 py-3.5 border-t border-slate-100 bg-slate-50 flex justify-end">
                    <button type="button" @click="showNoteModal = false" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </template>

</div>
@endsection