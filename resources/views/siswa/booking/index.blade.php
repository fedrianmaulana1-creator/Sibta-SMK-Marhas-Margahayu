@extends('layouts.siswa')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{ openModal: false, openDetailModal: false, selectedSchedule: null, selectedBooking: null }">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Booking Bimbingan</h2>
            <p class="text-xs text-slate-500 mt-1">Pilih slot jadwal bimbingan yang dibuka oleh Guru Pembimbing Anda. Klik baris riwayat untuk melihat rincian atau membatalkan booking.</p>
        </div>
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

    <!-- Banner Status Penguncian  -->
    @if($isSiapSidang ?? false)
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-xs font-medium flex items-center gap-3">
            <span class="px-2 py-0.5 rounded-full bg-emerald-600 text-white font-bold text-[10px] uppercase">Siap Sidang</span>
            <span>Selamat! Status bimbingan Anda sudah dinyatakan <strong>Siap Sidang</strong> oleh Guru Pembimbing. Pemesanan jadwal baru otomatis ditutup.</span>
        </div>
    @elseif($hasActiveBooking ?? false)
        <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3.5 rounded-xl text-xs font-medium flex items-center gap-3">
            <span class="px-2 py-0.5 rounded-full bg-amber-500 text-white font-bold text-[10px] uppercase">Info</span>
            <span>Anda masih memiliki jadwal bimbingan aktif (Menunggu / Disetujui). Selesaikan sesi atau batalkan pengajuan sebelumnya untuk memesan slot lain.</span>
        </div>
    @endif

    <!-- Card Slot Jadwal Tersedia -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">
        <h3 class="font-bold text-base text-slate-800 flex items-center gap-2 border-b border-slate-100 pb-3">
            <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Slot Jadwal Bimbingan Tersedia
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($availableSchedules as $schedule)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:border-blue-300 hover:bg-blue-50/30 transition space-y-3 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">Tersedia</span>
                            <span class="text-[10px] font-bold text-slate-500 bg-slate-200/70 px-2 py-0.5 rounded-full">
                                Kuota: {{ $schedule->bookings ? $schedule->bookings->where('status', 'disetujui')->count() : 0 }}/{{ $schedule->kuota ?? 1 }} Siswa
                            </span>
                        </div>
                        <h4 class="font-bold text-slate-800 text-sm mt-2">
                            {{ \Carbon\Carbon::parse($schedule->tanggal)->translatedFormat('l, d F Y') }}
                        </h4>
                        <p class="text-xs font-mono font-semibold text-slate-600 mt-0.5">
                            Jam: {{ $schedule->jam_mulai }} - {{ $schedule->jam_selesai }} WIB
                        </p>
                    </div>

                    @if($isSiapSidang ?? false)
                        <button type="button" disabled class="w-full py-2 bg-slate-200 text-slate-500 rounded-xl text-xs font-bold cursor-not-allowed">
                            Sudah Siap Sidang
                        </button>
                    @elseif($hasActiveBooking ?? false)
                        <button type="button" disabled class="w-full py-2 bg-slate-200 text-slate-500 rounded-xl text-xs font-bold cursor-not-allowed">
                            Masih Ada Booking Aktif
                        </button>
                    @else
                        <button 
                            type="button"
                            @click="openModal = true; selectedSchedule = {{ json_encode($schedule) }}" 
                            class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-xs">
                            Pesan Slot Ini
                        </button>
                    @endif
                </div>
            @empty
                <div class="col-span-full p-8 text-center border border-dashed border-slate-200 rounded-xl">
                    <p class="text-xs text-slate-400">Belum ada slot jadwal bimbingan yang dibuka oleh Guru Pembimbing Anda.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Tabel Riwayat Booking Bimbingan Saya -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-base text-slate-800">Riwayat Pengajuan Booking Saya</h3>
            <span class="text-[11px] text-slate-400">Klik baris untuk melihat catatan lengkap</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">Hari & Tanggal</th>
                        <th class="p-4">Waktu / Sesi</th>
                        <th class="p-4">Status Booking</th>
                        <th class="p-4">Info Rincian</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($myBookings as $booking)
                        <tr @click="openDetailModal = true; selectedBooking = {{ json_encode($booking->load('schedule')) }}" class="hover:bg-slate-50/80 cursor-pointer transition">
                            
                            <!-- Kolom 1: Hari & Tanggal -->
                            <td class="p-4 font-bold text-slate-800 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($booking->schedule->tanggal)->translatedFormat('l, d M Y') }}
                            </td>

                            <!-- Kolom 2: Waktu / Sesi -->
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-mono text-[11px] font-semibold">
                                    {{ $booking->schedule->jam_mulai }} - {{ $booking->schedule->jam_selesai }} WIB
                                </span>
                            </td>

                            <!-- Kolom 3: Status Badge -->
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

                            <!-- Kolom 4: Info Rincian (Indikator Catatan) -->
                            <td class="p-4 whitespace-nowrap">
                                @if($booking->catatan_guru)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Ada Tanggapan Guru
                                    </span>
                                @elseif($booking->catatan_siswa)
                                    <span class="text-[11px] text-slate-500">Catatan terkirim &bull; <span class="text-blue-600 font-semibold">Lihat detail</span></span>
                                @else
                                    <span class="text-[11px] text-slate-400">Klik baris untuk detail</span>
                                @endif
                            </td>

                            <!-- Kolom 5: Aksi Batalkan Langsung -->
                            <td class="p-4 whitespace-nowrap text-right" @click.stop>
                                @if($booking->status == 'menunggu')
                                    <form action="{{ route('siswa.booking.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pengajuan booking ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-lg text-[11px] font-bold transition">
                                            Batalkan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">
                                Belum ada riwayat booking bimbingan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100">
            {{ $myBookings->links() }}
        </div>
    </div>

    <!-- 1. MODAL DETAIL RINCIAN BOOKING SISWA -->
    <template x-teleport="body">
        <div x-show="openDetailModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-xl w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openDetailModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Detail Pengajuan Booking</h3>
                    <button @click="openDetailModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                <template x-if="selectedBooking">
                    <div class="space-y-4 text-xs">
                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 flex justify-between items-center">
                            <div>
                                <p class="text-slate-400 font-semibold uppercase text-[10px]">Waktu Bimbingan:</p>
                                <p class="text-slate-800 font-bold text-sm mt-0.5" x-text="selectedBooking.schedule ? selectedBooking.schedule.tanggal : '-'"></p>
                                <p class="text-slate-500 font-mono" x-text="selectedBooking.schedule ? selectedBooking.schedule.jam_mulai + ' - ' + selectedBooking.schedule.jam_selesai + ' WIB' : ''"></p>
                            </div>
                            <div>
                                <template x-if="selectedBooking.status == 'disetujui'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 uppercase">Disetujui</span>
                                </template>
                                <template x-if="selectedBooking.status == 'ditolak'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 uppercase">Ditolak</span>
                                </template>
                                <template x-if="selectedBooking.status == 'selesai'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 uppercase">Selesai</span>
                                </template>
                                <template x-if="selectedBooking.status == 'dibatalkan'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 uppercase">Dibatalkan</span>
                                </template>
                                <template x-if="selectedBooking.status == 'menunggu'">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 uppercase">Menunggu</span>
                                </template>
                            </div>
                        </div>

                        <div>
                            <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Tujuan / Catatan Pengajuan Anda:</p>
                            <div class="mt-1 p-3.5 bg-slate-50 rounded-xl border border-slate-100 text-slate-700 leading-relaxed whitespace-pre-line max-h-48 overflow-y-auto break-words break-all" x-text="selectedBooking.catatan_siswa || 'Tidak ada catatan khusus.'"></div>
                        </div>

                        <template x-if="selectedBooking.catatan_guru">
                            <div>
                                <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Catatan / Tanggapan Guru Pembimbing:</p>
                                <div class="mt-1 p-3.5 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 leading-relaxed whitespace-pre-line max-h-40 overflow-y-auto font-medium break-words break-all" x-text="selectedBooking.catatan_guru"></div>
                            </div>
                        </template>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <template x-if="selectedBooking.status == 'menunggu'">
                                <form :action="'/siswa/booking/' + selectedBooking.id + '/cancel'" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pengajuan booking ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-xl text-xs font-bold transition">
                                        Batalkan Booking
                                    </button>
                                </form>
                            </template>
                            <button type="button" @click="openDetailModal = false" class="px-5 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold hover:bg-slate-900 transition ml-auto">Tutup</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </template>

    <!-- 2. MODAL FORM AJUKAN BOOKING -->
    <template x-teleport="body">
        <div x-show="openModal" class="fixed inset-0 h-full w-full z-[9999] overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-200" @click.away="openModal = false">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-base text-slate-800">Ajukan Booking Bimbingan</h3>
                    <button @click="openModal = false" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
                </div>

                <template x-if="selectedSchedule">
                    <form action="{{ route('siswa.booking.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="schedule_id" :value="selectedSchedule.id">

                        <div class="bg-blue-50 p-3.5 rounded-xl border border-blue-100 text-xs space-y-1">
                            <p class="text-slate-500 font-semibold">Tanggal: <span class="text-blue-900 font-bold" x-text="selectedSchedule.tanggal"></span></p>
                            <p class="text-slate-500 font-semibold">Jam: <span class="text-blue-900 font-bold" x-text="selectedSchedule.jam_mulai + ' - ' + selectedSchedule.jam_selesai + ' WIB'"></span></p>
                        </div>

                        <div x-data="{ note: '' }">
                            <div class="flex justify-between items-center mb-1.5">
                                <label class="block text-xs font-semibold text-slate-700">Tujuan / Catatan Bimbingan (Opsional)</label>
                                <span class="text-[10px] text-slate-400" x-text="note.length + '/500 karakter'"></span>
                            </div>
                            <textarea 
                                name="catatan_siswa" 
                                x-model="note" 
                                maxlength="500" 
                                rows="3" 
                                placeholder="Contoh: Ingin bimbingan revisi BAB 1 dan penyerahan draft proposal..." 
                                class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"></textarea>
                            <p class="text-[10px] text-slate-400 mt-1">Tuliskan bab atau poin perbaikan yang ingin didiskusikan.</p>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                            <button type="button" @click="openModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md transition">Kirim Booking</button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </template>

</div>
@endsection