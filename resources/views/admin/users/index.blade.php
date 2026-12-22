@extends('layouts.admin')

@section('content')
@php
    $isTabAdmin = request('tab') === 'admin';
@endphp

<div class="space-y-6 max-w-7xl mx-auto">
    
    <!-- Header Page & Action Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ $isTabAdmin ? 'Manajemen Data Administrator' : 'Manajemen Seluruh Pengguna' }}
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                {{ $isTabAdmin
                    ? 'Kelola daftar akun Administrator pengelola sistem SIBTA SMK Marhas Margahayu.'
                    : 'Kelola data akun Admin, Guru Pembimbing, dan Siswa TA SMK Marhas Margahayu.' }}
            </p>
        </div>
        <a href="{{ route('admin.users.create', $isTabAdmin ? ['role' => 'admin'] : []) }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/20 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            {{ $isTabAdmin ? 'Tambah Admin Baru' : 'Tambah Pengguna Baru' }}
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

    <!-- Alert Error -->
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center justify-between shadow-xs">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row gap-3">
            @if($isTabAdmin)
                <input type="hidden" name="tab" value="admin">
                <input type="hidden" name="role" value="admin">
            @endif

            <div class="flex-1 relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="{{ $isTabAdmin ? 'Cari nama, NIP/ID admin, atau email...' : 'Cari nama, NIS/NIP, kelas, email, atau jurusan...' }}"
                    class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>

            @unless($isTabAdmin)
                <div class="w-full sm:w-40">
                    <select name="role" class="w-full py-2 text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Role</option>
                        <option value="siswa" {{ request('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                        <option value="guru" {{ request('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div class="w-full sm:w-56">
                    <select name="jurusan" class="w-full py-2 text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Jurusan</option>
                        <option value="Teknik Mesin & Otomotif" {{ request('jurusan') == 'Teknik Mesin & Otomotif' ? 'selected' : '' }}>TMO</option>
                        <option value="Pengembangan Perangkat Lunak dan Gim" {{ request('jurusan') == 'Pengembangan Perangkat Lunak dan Gim' ? 'selected' : '' }}>PPLG</option>
                    </select>
                </div>
            @endunless

            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl">Cari</button>
                @if(request('search') || (!$isTabAdmin && (request('role') || request('jurusan'))))
                    <a href="{{ route('admin.users.index', $isTabAdmin ? ['tab' => 'admin', 'role' => 'admin'] : []) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Data Pengguna -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="p-4">NIS / NIP</th>
                        <th class="p-4">Nama Lengkap &amp; Identitas</th>
                        @unless($isTabAdmin)
                            <th class="p-4">Jurusan</th>
                        @endunless
                        <th class="p-4">Email</th>
                        <th class="p-4">{{ $isTabAdmin ? 'Hak Akses' : 'Status / Info Tambahan' }}</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/80">
                            <td class="p-4 font-mono font-medium text-slate-600 whitespace-nowrap">{{ $user->nis_nip ?? '-' }}</td>
                            <td class="p-4">
                                <p class="font-bold text-slate-800">{{ $user->name }}</p>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                    @if($user->role == 'admin')
                                        <span class="px-2 py-0.5 rounded text-[9px] font-extrabold bg-purple-100 text-purple-700 uppercase">Administrator</span>
                                    @elseif($user->role == 'guru')
                                        <span class="px-2 py-0.5 rounded text-[9px] font-extrabold bg-emerald-100 text-emerald-700 uppercase">Guru Pembimbing</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[9px] font-extrabold bg-blue-100 text-blue-700 uppercase">Siswa TA</span>
                                        @if($user->kelas)
                                            <span class="px-2 py-0.5 rounded text-[9px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                                {{ $user->kelas }}
                                            </span>
                                        @endif
                                        @if($user->jenis_kelamin)
                                            <span class="text-[10px] text-slate-500">• {{ $user->jenis_kelamin }}</span>
                                        @endif
                                    @endif
                                </div>
                            </td>
                            @unless($isTabAdmin)
                                <td class="p-4 font-semibold text-slate-700 whitespace-nowrap">
                                    @if(in_array($user->role, ['siswa', 'guru']) && $user->jurusan)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 inline-block">
                                            {{ $user->jurusan }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 font-normal">-</span>
                                    @endif
                                </td>
                            @endunless
                            <td class="p-4 text-slate-600 font-mono whitespace-nowrap">{{ $user->email }}</td>
                            <td class="p-4 whitespace-nowrap">
                                @if($user->role == 'siswa')
                                    @if($user->pembimbing)
                                        <span class="text-emerald-600 font-semibold text-[11px] flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Plotting: {{ $user->pembimbing->name }}
                                        </span>
                                    @else
                                        <span class="text-amber-500 font-semibold italic text-[11px]">Belum Diplotting</span>
                                    @endif
                                @elseif($user->role == 'guru')
                                    <span class="text-slate-600 font-medium text-[11px]">
                                        Kuota: <strong>{{ $user->kuota_bimbingan ?? 10 }} Siswa</strong>
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600">Akses Penuh Sistem</span>
                                @endif
                            </td>
                            <td class="p-4 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg" title="Edit Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    
                                    <!-- Fitur Hapus Akun (Termasuk Akun Admin Lain) -->
                                    @if($user->id !== Auth::id())
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg" title="Hapus Akun">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isTabAdmin ? 5 : 6 }}" class="p-8 text-center text-slate-400">
                                Belum ada data pengguna yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-t border-slate-100">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>

</div>
@endsection
