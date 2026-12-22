@extends('layouts.guru')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Data Siswa Bimbingan</h2>
            <p class="text-xs text-slate-500 mt-1">Pantau identitas kelas, progres tahapan Tugas Akhir, dan kesiapan sidang siswa bimbingan Anda.</p>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('guru.siswa.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa, NIS, kelas, atau jurusan..." class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">Cari</button>
                @if(request('search'))
                    <a href="{{ route('guru.siswa.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Siswa Bimbingan -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">Siswa</th>
                        <th class="p-4">Kelas</th>
                        <th class="p-4">Jenis Kelamin</th>
                        <th class="p-4">Progress Tahapan TA</th>
                        <th class="p-4 text-center">Aksi / Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($siswaList as $siswa)
                        @php $prog = $siswa->progress_data; @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Kolom 1: Nama, NIS & Jurusan -->
                            <td class="p-4 whitespace-nowrap">
                                <p class="font-bold text-slate-800">{{ $siswa->name }}</p>
                                <p class="text-[10px] text-slate-400 font-mono mt-0.5">
                                    NIS: {{ $siswa->nis_nip ?? '-' }}
                                    @if($siswa->jurusan)
                                        &bull; <span class="font-sans font-semibold text-emerald-700">{{ $siswa->jurusan }}</span>
                                    @endif
                                </p>
                            </td>

                            <!-- Kolom 2: Kelas (Terpisah) -->
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    {{ $siswa->kelas ?? '-' }}
                                </span>
                            </td>

                            <!-- Kolom 3: Jenis Kelamin (Terpisah) -->
                            <td class="p-4 whitespace-nowrap text-slate-600 font-medium">
                                {{ $siswa->jenis_kelamin ?? '-' }}
                            </td>

                            <!-- Kolom 4: Progress Interaktif -->
                            <td class="p-4 min-w-[230px]">
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-[11px]">
                                        @if($prog['siap_sidang'])
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-purple-100 text-purple-700 uppercase">Siap Sidang</span>
                                        @elseif($prog['log_count'] > 0)
                                            <span class="font-bold text-emerald-700">Tahap Bimbingan & Revisi ({{ $prog['log_count'] }}x)</span>
                                        @elseif($prog['booking_count'] > 0)
                                            <span class="font-bold text-blue-700">Jadwal Bimbingan Aktif</span>
                                        @elseif($prog['judul_acc'])
                                            <span class="font-bold text-emerald-600">Judul TA ACC</span>
                                        @else
                                            <span class="font-semibold text-amber-600">Menunggu ACC Judul TA</span>
                                        @endif
                                        <span class="font-mono font-bold text-slate-600">{{ $prog['persen'] }}%</span>
                                    </div>

                                    <!-- Progress Bar -->
                                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full transition-all duration-300 {{ $prog['siap_sidang'] ? 'bg-purple-600' : 'bg-emerald-500' }}"
                                             @style(['width' => $prog['persen'] . '%'])></div>
                                    </div>

                                    <!-- Mini Indikator 4 Langkah -->
                                    <div class="flex items-center gap-1.5 text-[10px] text-slate-500">
                                        <span class="{{ $prog['judul_acc'] ? 'text-emerald-600 font-bold' : 'text-slate-400' }}">1.Judul</span>
                                        <span>&rarr;</span>
                                        <span class="{{ $prog['booking_count'] > 0 ? 'text-emerald-600 font-bold' : 'text-slate-400' }}">2.Jadwal</span>
                                        <span>&rarr;</span>
                                        <span class="{{ $prog['log_count'] > 0 ? 'text-emerald-600 font-bold' : 'text-slate-400' }}">3.Revisi</span>
                                        <span>&rarr;</span>
                                        <span class="{{ $prog['siap_sidang'] ? 'text-purple-700 font-extrabold' : 'text-slate-400' }}">4.Sidang</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Kolom 5: Aksi -->
                            <td class="p-4 text-center whitespace-nowrap">
                                <a href="{{ route('guru.siswa.show', $siswa->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-[11px] font-bold transition shadow-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Lihat Progress & Riwayat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">
                                Belum ada siswa yang ditugaskan kepada Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100">
            {{ $siswaList->withQueryString()->links() }}
        </div>
    </div>

</div>
@endsection