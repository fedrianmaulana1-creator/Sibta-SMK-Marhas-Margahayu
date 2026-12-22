@extends('layouts.guru')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{ openModal: false, selectedBooking: null, actionStatus: '' }">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Persetujuan Booking Bimbingan</h2>
            <p class="text-xs text-slate-500 mt-1">Klik baris siswa untuk melihat catatan dari siswa maupun guru serta memproses status bimbingan.</p>
        </div>
    </div>

    <!-- Alert Success -->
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

    <!-- Filter Status -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('guru.booking.index') }}" class="flex flex-wrap gap-3 items-center">
            <span class="text-xs font-bold text-slate-600">Filter Status:</span>
            <a href="{{ route('guru.booking.index') }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ !request('status') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Semua</a>
            <a href="{{ route('guru.booking.index', ['status' => 'menunggu']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') == 'menunggu' ? 'bg-amber-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Menunggu</a>
            <a href="{{ route('guru.booking.index', ['status' => 'disetujui']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') == 'disetujui' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Disetujui</a>
            <a href="{{ route('guru.booking.index', ['status' => 'ditolak']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') == 'ditolak' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Ditolak</a>
            <a href="{{ route('guru.booking.index', ['status' => 'selesai']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('status') == 'selesai' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Selesai</a>
        </form>
    </div>

    <!-- Tabel Permintaan Booking -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">Siswa Pemesan</th>
                        <th class="p-4">Kelas</th>
                        <th class="p-4">Jenis Kelamin</th>
                        <th class="p-4">Waktu Bimbingan</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center w-44">Aksi Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($bookingList as $booking)
                        <tr @click="openModal = true; selectedBooking = {{ json_encode($booking) }}; actionStatus = '{{ $booking->status == 'menunggu' ? 'disetujui' : $booking->status }}'"
                            class="hover:bg-slate-50/80 cursor-pointer transition">
                            
                            <!-- Kolom 1: Siswa Pemesan -->
                            <td class="p-4 font-bold text-slate-800 whitespace-nowrap">
                                {{ $booking->siswa->name }}
                                <p class="text-[10px] text-slate-400 font-normal font-mono mt-0.5">{{ $booking->siswa->nis_nip ?? '-' }}</p>
                            </td>

                            <!-- Kolom 2: Kelas -->
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    {{ $booking->siswa->kelas ?? '-' }}
                                </span>
                            </td>

                            <!-- Kolom 3: Jenis Kelamin -->
                            <td class="p-4 whitespace-nowrap text-slate-600 font-medium">
                                {{ $booking->siswa->jenis_kelamin ?? '-' }}
                            </td>

                            <!-- Kolom 4: Waktu Bimbingan -->
                            <td class="p-4 whitespace-nowrap">
                                <p class="font-bold text-slate-800">
                                    {{ \Carbon\Carbon::parse($booking->schedule->tanggal)->translatedFormat('d M Y') }}
                                </p>
                                <p class="text-[11px] text-slate-500 font-mono">
                                    {{ $booking->schedule->jam_mulai }} - {{ $booking->schedule->jam_selesai }} WIB
                                </p>
                            </td>

                            <!-- Kolom 5: Status -->
                            <td class="p-4 whitespace-nowrap">
                                @if($booking->status == 'disetujui')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">Disetujui</span>
                                @elseif($booking->status == 'ditolak')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 uppercase">Ditolak</span>
                                @elseif($booking->status == 'selesai')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700 uppercase">Selesai</span>
                                @elseif($booking->status == 'dibatalkan')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 uppercase">Dibatalkan</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">Menunggu</span>
                                @endif
                            </td>

                            <!-- Kolom 6: Aksi Keputusan  -->
                            <td class="p-4 whitespace-nowrap" @click.stop>
                                <div class="w-36 mx-auto flex items-center justify-between gap-2">
                                    <button 
                                        @click="openModal = true; selectedBooking = {{ json_encode($booking) }}; actionStatus = '{{ $booking->status == 'menunggu' ? 'disetujui' : $booking->status }}'"
                                        class="h-8 flex-1 px-3 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-[11px] font-bold inline-flex items-center justify-center transition">
                                        Proses Status
                                    </button>

                                    @if(in_array($booking->status, ['ditolak', 'dibatalkan']))
                                        <form action="{{ route('guru.booking.destroy', $booking->id) }}" method="POST" class="inline-flex m-0 shrink-0" onsubmit="return confirm('Hapus data penolakan ini dari daftar Anda? Siswa tetap akan melihat catatan penolakan di riwayatnya.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="h-8 w-8 inline-flex items-center justify-center text-rose-600 bg-rose-50/70 hover:bg-rose-100 rounded-xl border border-rose-200 transition" title="Hapus dari daftar">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @else
                                        <span class="h-8 w-8 shrink-0 inline-block" aria-hidden="true"></span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                Belum ada pengajuan booking bimbingan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100">
            {{ $bookingList->withQueryString()->links() }}
        </div>
    </div>

    <!-- Modal Detail Catatan & Keputusan Booking -->
    <template x-teleport="body">
        <div x-show="openModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Detail Catatan & Proses Booking</h3>
                    <button @click="openModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                <template x-if="selectedBooking">
                    <form :action="'/guru/booking/' + selectedBooking.id + '/status'" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <!-- Identitas Siswa & Waktu Bimbingan -->
                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 text-xs space-y-1.5">
                            <p class="text-slate-500 font-semibold">
                                Pemesan: <span class="text-slate-800 font-bold" x-text="selectedBooking.siswa.name"></span>
                                <span class="text-slate-400 font-mono" x-text="'(' + (selectedBooking.siswa.nis_nip || '-') + ')'"></span>
                            </p>
                            <div class="grid grid-cols-2 gap-2 pt-0.5">
                                <p class="text-slate-500 font-semibold">Kelas: <span class="text-indigo-700 font-bold" x-text="selectedBooking.siswa.kelas || '-'"></span></p>
                                <p class="text-slate-500 font-semibold">Jenis Kelamin: <span class="text-slate-800 font-bold" x-text="selectedBooking.siswa.jenis_kelamin || '-'"></span></p>
                            </div>
                            <p class="text-slate-500 font-semibold pt-1 border-t border-slate-200/70">
                                Jadwal: <span class="text-slate-800 font-bold" x-text="selectedBooking.schedule.tanggal + ' (' + selectedBooking.schedule.jam_mulai + ' - ' + selectedBooking.schedule.jam_selesai + ' WIB)'"></span>
                            </p>
                        </div>

                        <!-- Catatan dari Siswa -->
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Tujuan / Catatan dari Siswa</label>
                            <div class="p-3 bg-amber-50/70 border border-amber-100 rounded-xl text-xs text-slate-700 leading-relaxed"
                                 x-text="selectedBooking.catatan_siswa || 'Tidak ada catatan dari siswa.'">
                            </div>
                        </div>

                        <!-- Catatan Guru Sebelumnya  -->
                        <template x-if="selectedBooking.catatan_guru">
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Catatan Guru Tersimpan</label>
                                <div class="p-3 bg-emerald-50/70 border border-emerald-100 rounded-xl text-xs text-slate-700 leading-relaxed"
                                     x-text="selectedBooking.catatan_guru">
                                </div>
                            </div>
                        </template>

                        <!-- Status Persetujuan -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status Persetujuan <span class="text-rose-500">*</span></label>
                            <select name="status" x-model="actionStatus" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                                <option value="disetujui">Setujui Booking</option>
                                <option value="ditolak">Tolak Booking (Lepas Slot)</option>
                                <option value="selesai">Tandai Selesai Bimbingan</option>
                            </select>
                        </div>

                        <!-- Input / Ubah Catatan Guru -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Guru (Opsional / Alasan Tolak)</label>
                            <textarea name="catatan_guru" x-model="selectedBooking.catatan_guru" rows="3" placeholder="Tulis catatan konfirmasi tempat, instruksi sebelum bimbingan, atau alasan menolak..." class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500"></textarea>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                            <template x-if="['disetujui', 'selesai'].includes(selectedBooking.status)">
                                <a :href="'{{ route('guru.riwayat.index') }}?open_modal=1&siswa_id=' + selectedBooking.siswa_id + '&tanggal=' + selectedBooking.schedule.tanggal + '&catatan_awal=' + encodeURIComponent(selectedBooking.catatan_guru || selectedBooking.catatan_siswa || '')"
                                   class="px-3.5 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 rounded-xl text-xs font-bold transition">
                                    + Lanjut Catat Revisi
                                </a>
                            </template>
                            <div class="flex items-center gap-2 ml-auto">
                                <button type="button" @click="openModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md transition">Simpan Perubahan</button>
                            </div>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </template>

</div>
@endsection