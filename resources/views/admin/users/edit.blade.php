@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto" x-data="{ selectedRole: '{{ old('role', $user->role) }}' }">
    
    <!-- Header Page -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Edit Data Pengguna</h2>
            <p class="text-xs text-slate-500 mt-1">Perbarui informasi akun milik {{ $user->name }}.</p>
        </div>
        <a href="{{ route('admin.users.index', $user->role === 'admin' ? ['role' => 'admin'] : []) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl flex items-center gap-2">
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

    <!-- Form Edit User -->
    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-200">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Peran / Role Pengguna -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Peran Sistem (Role) <span class="text-rose-500">*</span></label>
                    <select name="role" x-model="selectedRole" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>Siswa Tugas Akhir</option>
                        <option value="guru" {{ old('role', $user->role) == 'guru' ? 'selected' : '' }}>Guru Pembimbing</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>

                <!-- NIS / NIP -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">NIS / NIP</label>
                    <input type="text" name="nis_nip" value="{{ old('nis_nip', $user->nis_nip) }}" placeholder="Nomor Induk Siswa / NIP Guru" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>

                <!-- Kelas (Khusus Siswa) -->
                <div x-show="selectedRole === 'siswa'">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kelas <span class="text-rose-500">*</span></label>
                    <input type="text" name="kelas" :disabled="selectedRole !== 'siswa'" value="{{ old('kelas', $user->kelas) }}" placeholder="Contoh: XII PPLG 1 / XII TMO 2" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Jenis Kelamin (Khusus Siswa) -->
                <div x-show="selectedRole === 'siswa'">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Kelamin <span class="text-rose-500">*</span></label>
                    <select name="jenis_kelamin" :disabled="selectedRole !== 'siswa'" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <!-- Pilihan Jurusan (Siswa & Guru) -->
                <div x-show="selectedRole === 'siswa' || selectedRole === 'guru'">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jurusan / Kompetensi Keahlian <span class="text-rose-500">*</span></label>
                    <select name="jurusan" :disabled="selectedRole === 'admin'" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- Pilih Jurusan --</option>
                        <option value="Teknik Mesin & Otomotif" {{ in_array(old('jurusan', $user->jurusan), ['Teknik Mesin & Otomotif', 'Teknik Mesin Plus Otomotif', 'TMO']) ? 'selected' : '' }}>Teknik Mesin &amp; Otomotif</option>
                        <option value="Pengembangan Perangkat Lunak dan Gim" {{ in_array(old('jurusan', $user->jurusan), ['Pengembangan Perangkat Lunak dan Gim', 'PPLG', 'RPL']) ? 'selected' : '' }}>Pengembangan Perangkat Lunak dan Gim</option>
                    </select>
                </div>

                <!-- Kuota Bimbingan (Hanya Tampil Jika Role Guru) -->
                <div x-show="selectedRole === 'guru'">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kuota Maksimal Bimbingan</label>
                    <input type="number" name="kuota_bimbingan" :disabled="selectedRole !== 'guru'" value="{{ old('kuota_bimbingan', $user->kuota_bimbingan ?: 10) }}" min="1" max="50" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Password Baru (Opsional) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password Baru <span class="text-slate-400 font-normal">(Kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Konfirmasi Password Baru -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi password baru" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.users.index', $user->role === 'admin' ? ['role' => 'admin'] : []) }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/20">Perbarui Akun</button>
            </div>
        </form>
    </div>

</div>
@endsection