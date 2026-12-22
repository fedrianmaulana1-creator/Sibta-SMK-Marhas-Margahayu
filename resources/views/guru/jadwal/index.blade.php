@extends('layouts.guru')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{ openModal: {{ $errors->any() ? 'true' : 'false' }}, openDetailModal: false, selectedJadwal: null }">
    
    <!-- Header Page & Action Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Pengelolaan Jadwal Bimbingan</h2>
            <p class="text-xs text-slate-500 mt-1">Buka slot waktu bimbingan beserta kapasitas kuota siswa. Klik baris jadwal untuk melihat daftar siswa yang memesan.</p>
        </div>
        <button @click="openModal = true" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md shadow-emerald-600/20 transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Slot Jadwal
        </button>
    </div>

    <!-- Alert Status Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <!-- Alert Status Error -->
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold space-y-1">
            <p class="font-bold">Gagal menambahkan jadwal:</p>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tabel Daftar Slot Jadwal Guru -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">Tanggal Bimbingan</th>
                        <th class="p-4">Waktu (Mulai - Selesai)</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Kuota Slot</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($jadwalList as $jadwal)
                        @php
                            $disetujuiCount = $jadwal->bookings ? $jadwal->bookings->where('status', 'disetujui')->count() : 0;
                            $selesaiCount = $jadwal->bookings ? $jadwal->bookings->where('status', 'selesai')->count() : 0;
                            $totalPengaju = $jadwal->bookings ? $jadwal->bookings->whereIn('status', ['menunggu', 'disetujui', 'selesai'])->count() : 0;
                        @endphp
                        <tr @click="openDetailModal = true; selectedJadwal = {{ json_encode($jadwal->load('bookings.siswa')) }}" class="hover:bg-slate-50/80 cursor-pointer transition">
                            
                            <!-- Kolom 1: Tanggal -->
                            <td class="p-4 font-bold text-slate-800 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('l, d F Y') }}
                                <p class="text-[10px] text-slate-400 font-normal mt-0.5">Klik baris untuk lihat detail pemesan ({{ $totalPengaju }} pengaju)</p>
                            </td>

                            <!-- Kolom 2: Jam -->
                            <td class="p-4 font-mono font-semibold text-slate-700 whitespace-nowrap">
                                {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }} WIB
                            </td>

                            <!-- Kolom 3: Status -->
                            <td class="p-4 whitespace-nowrap">
                                @if($jadwal->status == 'dipesan')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">Penuh / Dipesan</span>
                                @elseif($jadwal->status == 'selesai')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 uppercase">Selesai</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">Tersedia</span>
                                @endif
                            </td>

                            <!-- Kolom 4: Kuota Slot -->
                            <td class="p-4 whitespace-nowrap">
                                @if($jadwal->status == 'selesai')
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                        {{ $selesaiCount }}/{{ $jadwal->kuota ?? 1 }} Siswa Selesai
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 text-slate-700">
                                        {{ $disetujuiCount }}/{{ $jadwal->kuota ?? 1 }} Siswa Disetujui
                                    </span>
                                @endif
                            </td>

                            <!-- Kolom 5: Tombol Hapus  -->
                            <td class="p-4 text-center whitespace-nowrap" @click.stop>
                                @if($jadwal->status == 'tersedia')
                                    <form action="{{ route('guru.jadwal.destroy', $jadwal->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus slot jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Slot">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[11px] text-slate-400 italic">Terkunci</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">
                                Belum ada slot jadwal bimbingan yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100">
            {{ $jadwalList->links() }}
        </div>
    </div>

    <!-- 1. MODAL DETAIL RINCIAN PEMESANAN SLOT JADWAL -->
    <template x-teleport="body">
        <div x-show="openDetailModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-xl w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openDetailModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Detail Pemesan Slot Bimbingan</h3>
                    <button @click="openDetailModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                <template x-if="selectedJadwal">
                    <div class="space-y-4 text-xs">
                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-slate-400 font-semibold uppercase text-[10px]">Tanggal Bimbingan:</p>
                                <p class="text-slate-800 font-bold text-xs mt-0.5" x-text="selectedJadwal.tanggal"></p>
                            </div>
                            <div>
                                <p class="text-slate-400 font-semibold uppercase text-[10px]">Waktu & Kapasitas:</p>
                                <p class="text-slate-800 font-bold text-xs mt-0.5" x-text="selectedJadwal.jam_mulai + ' - ' + selectedJadwal.jam_selesai + ' WIB (Kuota: ' + (selectedJadwal.kuota || 1) + ' Siswa)'"></p>
                            </div>
                        </div>

                        <div>
                            <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px] mb-2">Daftar Siswa Pengaju Booking:</p>
                            
                            <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                                <template x-if="selectedJadwal.bookings && selectedJadwal.bookings.length > 0">
                                    <template x-for="bkg in selectedJadwal.bookings" :key="bkg.id">
                                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 flex justify-between items-center">
                                            <div>
                                                <p class="font-bold text-slate-800" x-text="bkg.siswa ? bkg.siswa.name : '-'"></p>
                                                <p class="text-[10px] text-slate-400 font-mono">NIS: <span x-text="bkg.siswa ? bkg.siswa.nis_nip : '-'"></span></p>
                                            </div>
                                            <div>
                                                <template x-if="bkg.status == 'disetujui'">
                                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">Disetujui</span>
                                                </template>
                                                <template x-if="bkg.status == 'ditolak'">
                                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 uppercase">Ditolak</span>
                                                </template>
                                                <template x-if="bkg.status == 'dibatalkan'">
                                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-200 text-slate-600 uppercase">Dibatalkan</span>
                                                </template>
                                                <template x-if="bkg.status == 'selesai'">
                                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700 uppercase">Selesai</span>
                                                </template>
                                                <template x-if="bkg.status == 'menunggu'">
                                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">Menunggu</span>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                </template>

                                <template x-if="!selectedJadwal.bookings || selectedJadwal.bookings.length === 0">
                                    <div class="p-4 text-center text-slate-400 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                                        Belum ada siswa yang mengajukan booking pada slot ini.
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex justify-end">
                            <button type="button" @click="openDetailModal = false" class="px-5 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold hover:bg-slate-900 transition">Tutup</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </template>

    <!-- 2. MODAL TAMBAH SLOT JADWAL BARU -->
    <template x-teleport="body">
        <div x-show="openModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Tambah Slot Jadwal Baru</h3>
                    <button @click="openModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                @if(($jumlahSiswaBimbingan ?? 0) < 1)
                    <div class="bg-amber-50 border border-amber-200 text-amber-800 px-3.5 py-3 rounded-xl text-xs font-medium">
                        Anda belum memiliki siswa bimbingan yang di-plotting oleh Admin. Hubungi Admin terlebih dahulu untuk dapat membuka slot jadwal.
                    </div>
                @endif

                <form action="{{ route('guru.jadwal.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Bimbingan <span class="text-rose-500">*</span></label>
                        <input type="date" name="tanggal" min="{{ now()->format('Y-m-d') }}" value="{{ old('tanggal', now()->format('Y-m-d')) }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jam Mulai <span class="text-rose-500">*</span></label>
                            <input type="time" name="jam_mulai" value="{{ old('jam_mulai', '09:00') }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jam Selesai <span class="text-rose-500">*</span></label>
                            <input type="time" name="jam_selesai" value="{{ old('jam_selesai', '10:00') }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kuota Kapasitas Siswa <span class="text-rose-500">*</span></label>
                        <input type="number" name="kuota" min="1" max="{{ max(1, $jumlahSiswaBimbingan ?? 1) }}" value="{{ old('kuota', 1) }}" placeholder="Contoh: 1 (Privat) atau berkelompok" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required {{ ($jumlahSiswaBimbingan ?? 0) < 1 ? 'disabled' : '' }}>
                        <p class="text-[10px] text-slate-400 mt-1">Maksimal <strong>{{ $jumlahSiswaBimbingan ?? 0 }} siswa</strong> sesuai jumlah siswa bimbingan yang sudah di-plotting kepada Anda.</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                        <button type="button" @click="openModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md transition {{ ($jumlahSiswaBimbingan ?? 0) < 1 ? 'opacity-50 cursor-not-allowed' : '' }}" {{ ($jumlahSiswaBimbingan ?? 0) < 1 ? 'disabled' : '' }}>Simpan Slot</button>
                    </div>
                </form>
            </div>
        </div>
    </template>

</div>
@endsection
