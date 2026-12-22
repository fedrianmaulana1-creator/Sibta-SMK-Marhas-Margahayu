@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto" x-data="{ selectedRole: '{{ old('role', request('role', 'siswa')) }}' }">
    
    <!-- Header Page -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Tambah Pengguna Baru</h2>
            <p class="text-xs text-slate-500 mt-1">Buat akun baru untuk Admin, Guru Pembimbing, atau Siswa TA.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    <!-- Alert Error Validation -->
    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold space-y-1">
            <p class="font-bold">Terjadi kesalahan input:</p>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Tambah User -->
    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-200">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Peran / Role Pengguna -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Peran Sistem (Role) <span class="text-rose-500">*</span></label>
                    <select name="role" x-model="selectedRole" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="siswa">Siswa Tugas Akhir</option>
                        <option value="guru">Guru Pembimbing</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>

                <!-- NIS / NIP / NIK -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">NIS / NIP / NIK</label>
                    <input type="text" name="nis_nip" value="{{ old('nis_nip') }}" placeholder="Nomor Induk Siswa / NIP Guru" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap beserta gelar" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="email@smkmarhas.sch.id" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>

                <!-- Kelas (Khusus Siswa) -->
                <div x-show="selectedRole === 'siswa'">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kelas <span class="text-rose-500">*</span></label>
                    <input type="text" name="kelas" value="{{ old('kelas') }}" placeholder="Contoh: XII PPLG 1 / XII TMO 2" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" :required="selectedRole === 'siswa'">
                </div>

                <!-- Jenis Kelamin (Khusus Siswa) -->
                <div x-show="selectedRole === 'siswa'">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Kelamin <span class="text-rose-500">*</span></label>
                    <select name="jenis_kelamin" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" :required="selectedRole === 'siswa'">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <!-- Pilihan Jurusan (Siswa & Guru) -->
                <div x-show="selectedRole === 'siswa' || selectedRole === 'guru'">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jurusan / Kompetensi Keahlian <span class="text-rose-500">*</span></label>
                    <select name="jurusan" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" :required="selectedRole === 'siswa' || selectedRole === 'guru'">
                        <option value="">-- Pilih Jurusan --</option>
                        <option value="Teknik Mesin & Otomotif" {{ old('jurusan') == 'Teknik Mesin & Otomotif' ? 'selected' : '' }}>Teknik Mesin &amp; Otomotif</option>
                        <option value="Pengembangan Perangkat Lunak dan Gim" {{ old('jurusan') == 'Pengembangan Perangkat Lunak dan Gim' ? 'selected' : '' }}>Pengembangan Perangkat Lunak dan Gim</option>
                    </select>
                </div>

                <!-- Kuota Bimbingan (Guru) -->
                <div x-show="selectedRole === 'guru'">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kuota Maksimal Bimbingan</label>
                    <input type="number" name="kuota_bimbingan" value="{{ old('kuota_bimbingan', 10) }}" min="1" max="50" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Password <span class="text-rose-500">*</span></label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password di atas" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/20 transition">Simpan Akun Pengguna</button>
            </div>
        </form>
    </div>

</div>
@endsection