@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    <!-- Header Page & Action Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Manajemen Data Siswa TA</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola data akun siswa peserta tugas akhir, kelas, jurusan, dan penugasan pembimbing.</p>
        </div>
        <a href="{{ route('admin.siswa.create') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/20 transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Siswa TA
        </a>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('admin.siswa.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa, NIS, kelas, jurusan, atau email..." class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div class="sm:w-64">
                <select name="jurusan" onchange="this.form.submit()" class="w-full py-2 text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Jurusan</option>
                    <option value="Teknik Mesin & Otomotif" {{ request('jurusan') == 'Teknik Mesin & Otomotif' ? 'selected' : '' }}>
                        Teknik Mesin &amp; Otomotif (TMO)
                    </option>
                    <option value="Pengembangan Perangkat Lunak dan Gim" {{ request('jurusan') == 'Pengembangan Perangkat Lunak dan Gim' ? 'selected' : '' }}>
                        Pengembangan Perangkat Lunak dan Gim (PPLG)
                    </option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">Cari</button>
                @if(request('search') || request('jurusan'))
                    <a href="{{ route('admin.siswa.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>


    <!-- Tabel Data Siswa -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">NIS</th>
                        <th class="p-4">Nama Siswa</th>
                        <th class="p-4">Kelas</th>
                        <th class="p-4">Jenis Kelamin</th>
                        <th class="p-4">Jurusan</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Guru Pembimbing</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($siswas as $siswa)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4 font-mono font-medium text-slate-600 whitespace-nowrap">{{ $siswa->nis_nip ?? '-' }}</td>
                            <td class="p-4 whitespace-nowrap">
                                <p class="font-bold text-slate-800">{{ $siswa->name }}</p>
                                <p class="text-[10px] text-slate-400">Siswa Tugas Akhir</p>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    {{ $siswa->kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="p-4 whitespace-nowrap text-slate-600 font-medium">
                                {{ $siswa->jenis_kelamin ?? '-' }}
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">
                                    {{ $siswa->jurusan ?? 'RPL' }}
                                </span>
                            </td>
                            <td class="p-4 text-slate-600 font-mono whitespace-nowrap">{{ $siswa->email }}</td>
                            <td class="p-4 font-medium text-slate-700 whitespace-nowrap">
                                @if($siswa->pembimbing)
                                    <span class="text-emerald-600 font-semibold flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        {{ $siswa->pembimbing->name }}
                                    </span>
                                @else
                                    <span class="text-amber-500 italic text-[11px]">Belum Diplotting</span>
                                @endif
                            </td>
                            <td class="p-4 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus akun siswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Akun">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-slate-400">
                                Belum ada data siswa tugas akhir yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-t border-slate-100">
            {{ $siswas->withQueryString()->links() }}
        </div>
    </div>

</div>
@endsection