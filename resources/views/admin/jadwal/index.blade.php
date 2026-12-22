@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Jadwal &amp; Monitoring Bimbingan</h2>
            <p class="text-xs text-slate-500 mt-1">Pantau ketersediaan jadwal guru, status booking, deteksi bentrok jadwal, dan pembersihan slot darurat.</p>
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

    <!-- Filter Berdasarkan Guru, Jurusan, Status & Tanggal -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('admin.jadwal.index') }}" class="flex flex-col lg:flex-row gap-3">
            <div class="flex-1">
                <select name="guru_id" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Guru Pembimbing --</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}" {{ ($guruId ?? '') == $guru->id ? 'selected' : '' }}>{{ $guru->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-full lg:w-56">
                <select name="jurusan" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Jurusan --</option>
                    <option value="Teknik Mesin & Otomotif" {{ ($jurusan ?? '') == 'Teknik Mesin & Otomotif' ? 'selected' : '' }}>Teknik Mesin &amp; Otomotif</option>
                    <option value="Pengembangan Perangkat Lunak dan Gim" {{ ($jurusan ?? '') == 'Pengembangan Perangkat Lunak dan Gim' ? 'selected' : '' }}>Pengembangan Perangkat Lunak dan Gim</option>
                </select>
            </div>
            <div class="w-full lg:w-40">
                <select name="status" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Status --</option>
                    <option value="tersedia" {{ ($status ?? '') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipesan" {{ ($status ?? '') == 'dipesan' ? 'selected' : '' }}>Dipesan</option>
                    <option value="selesai" {{ ($status ?? '') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="w-full lg:w-44">
                <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">Filter Jadwal</button>
                @if(($guruId ?? '') || ($jurusan ?? '') || ($status ?? '') || ($tanggal ?? ''))
                    <a href="{{ route('admin.jadwal.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Jadwal & Status Booking -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Guru Pembimbing</th>
                        <th class="p-4">Tanggal &amp; Waktu</th>
                        <th class="p-4">Status Jadwal</th>
                        <th class="p-4">Pendaftar / Pemesan (Siswa)</th>
                        <th class="p-4 text-center">Deteksi Bentrok</th>
                        <th class="p-4 text-center">Aksi Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($schedules as $index => $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4 text-slate-500 font-medium whitespace-nowrap">{{ $schedules->firstItem() + $index }}</td>
                            <td class="p-4 whitespace-nowrap">
                                <p class="font-bold text-slate-800">{{ $item->guru->name ?? '-' }}</p>
                                @if($item->guru && $item->guru->jurusan)
                                    <p class="text-[10px] text-slate-400 mt-0.5">{{ $item->guru->jurusan }}</p>
                                @endif
                            </td>
                            <td class="p-4 font-mono text-slate-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}<br>
                                <span class="text-slate-400">{{ $item->jam_mulai }} - {{ $item->jam_selesai }} WIB</span>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                @if($item->status == 'tersedia')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Tersedia</span>
                                @elseif(in_array($item->status, ['dipesan', 'dibooking']))
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">Dipesan</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">Selesai</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($item->booking && $item->booking->siswa)
                                    <p class="font-bold text-slate-800">{{ $item->booking->siswa->name }}</p>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-0.5">
                                        @if($item->booking->siswa->kelas)
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                                {{ $item->booking->siswa->kelas }}
                                            </span>
                                        @endif
                                        @if($item->booking->siswa->jurusan)
                                            <span class="text-[10px] text-slate-500">{{ $item->booking->siswa->jurusan }}</span>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-blue-600 font-semibold block mt-0.5">Status Booking: {{ ucfirst($item->booking->status) }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum ada booking</span>
                                @endif
                            </td>
                            <td class="p-4 text-center whitespace-nowrap">
                                @if(in_array($item->id, $conflicts))
                                    <span class="px-2 py-1 bg-rose-100 text-rose-700 rounded-lg text-[10px] font-bold animate-pulse">⚠️ Bentrok Terdeteksi</span>
                                @else
                                    <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-semibold">Aman</span>
                                @endif
                            </td>
                            <td class="p-4 text-center whitespace-nowrap">
                                <form action="{{ route('admin.jadwal.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus slot jadwal bimbingan ini secara permanen?')">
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
                            <td colspan="7" class="p-8 text-center text-slate-400">Tidak ada data jadwal bimbingan yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-t border-slate-100">
            {{ $schedules->withQueryString()->links() }}
        </div>
    </div>

</div>
@endsection