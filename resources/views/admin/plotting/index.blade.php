@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Plotting Guru Pembimbing</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola dan tetapkan pembimbing tugas akhir siswa sesuai jurusan dan kuota bimbingan.</p>
        </div>
    </div>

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

    <!-- Filter Jurusan & Pencarian -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('admin.plotting.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa, NIS, kelas, atau nama guru..." class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="w-full sm:w-64">
                <select name="jurusan" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Jurusan --</option>
                    <option value="Teknik Mesin & Otomotif" {{ request('jurusan') == 'Teknik Mesin & Otomotif' ? 'selected' : '' }}>Teknik Mesin &amp; Otomotif</option>
                    <option value="Pengembangan Perangkat Lunak dan Gim" {{ request('jurusan') == 'Pengembangan Perangkat Lunak dan Gim' ? 'selected' : '' }}>Pengembangan Perangkat Lunak dan Gim</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">Filter</button>
                @if(request('search') || request('jurusan'))
                    <a href="{{ route('admin.plotting.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Form Penetapan Pembimbing -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 lg:col-span-1">
            <h3 class="font-bold text-slate-800 text-sm mb-4">Tetapkan Pembimbing Baru</h3>
            
            <form action="{{ route('admin.plotting.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Siswa (Belum Ada Pembimbing)</label>
                    <select name="siswa_id" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">-- Pilih Siswa ({{ $siswasTanpaPembimbing->count() }} tersedia) --</option>
                        @foreach($siswasTanpaPembimbing as $siswa)
                            <option value="{{ $siswa->id }}">
                                {{ $siswa->name }} - {{ $siswa->kelas ?? 'Tanpa Kelas' }} ({{ $siswa->jurusan ?? 'Belum ada jurusan' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Guru Pembimbing</label>
                    <select name="guru_id" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">-- Pilih Guru Pembimbing --</option>
                        @foreach($gurus as $guru)
                            @php
                                $maksKuota = $guru->kuota_bimbingan ?? 10;
                                $isPenuh = $guru->siswa_bimbingan_count >= $maksKuota;
                            @endphp
                            <option value="{{ $guru->id }}" {{ $isPenuh ? 'disabled' : '' }}>
                                {{ $guru->name }} [{{ $guru->jurusan ?? 'Umum' }}] ({{ $guru->siswa_bimbingan_count }}/{{ $maksKuota }}){{ $isPenuh ? ' - PENUH' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow transition">
                    Simpan &amp; Tetapkan Pembimbing
                </button>
            </form>

            <!-- Informasi Beban Guru -->
            <div class="mt-6 pt-4 border-t border-slate-100">
                <h4 class="text-xs font-bold text-slate-700 mb-2">Status Kuota Guru Pembimbing</h4>
                <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                    @foreach($gurus as $guru)
                        @php
                            $maksKuota = $guru->kuota_bimbingan ?? 10;
                            $isPenuh = $guru->siswa_bimbingan_count >= $maksKuota;
                        @endphp
                        <div class="flex justify-between items-center gap-2 text-[11px] text-slate-600 bg-slate-50 p-2.5 rounded-lg">
                            <div>
                                <p class="font-semibold text-slate-800">{{ $guru->name }}</p>
                                <p class="text-[10px] text-slate-400">{{ $guru->jurusan ?? '-' }}</p>
                            </div>
                            <span class="font-bold px-2 py-0.5 rounded whitespace-nowrap {{ $isPenuh ? 'bg-rose-100 text-rose-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ $guru->siswa_bimbingan_count }} / {{ $maksKuota }} Siswa
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Siswa yang Sudah Diplotting -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-slate-800 text-sm">Daftar Plotting Pembimbing Aktif</h3>
                <span class="text-[11px] font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                    Total: {{ $siswasSudahPlotting->count() }} Siswa
                </span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="p-3">No</th>
                            <th class="p-3">Siswa &amp; Kelas</th>
                            <th class="p-3">Jurusan</th>
                            <th class="p-3">Guru Pembimbing</th>
                            <th class="p-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($siswasSudahPlotting as $index => $item)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="p-3 font-medium text-slate-500">{{ $index + 1 }}</td>
                                <td class="p-3">
                                    <p class="font-bold text-slate-800">{{ $item->name }}</p>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                        <span class="font-mono text-[10px] text-slate-500">{{ $item->nis_nip ?? '-' }}</span>
                                        @if($item->kelas)
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                                {{ $item->kelas }}
                                            </span>
                                        @endif
                                        @if($item->jenis_kelamin)
                                            <span class="text-[10px] text-slate-400">• {{ $item->jenis_kelamin }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-3 text-slate-600">
                                    @if($item->jurusan)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 inline-block">
                                            {{ $item->jurusan }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="p-3">
                                    <p class="font-semibold text-blue-600">{{ $item->pembimbing->name ?? '-' }}</p>
                                    @if($item->pembimbing && $item->pembimbing->jurusan)
                                        <p class="text-[10px] text-slate-400">{{ $item->pembimbing->jurusan }}</p>
                                    @endif
                                </td>
                                <td class="p-3 text-center whitespace-nowrap">
                                    <form action="{{ route('admin.plotting.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Batalkan/ubah penugasan pembimbing untuk siswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg font-bold transition">
                                            Reset Plotting
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-slate-400">
                                    Belum ada siswa yang ditetapkan ke guru pembimbing.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection