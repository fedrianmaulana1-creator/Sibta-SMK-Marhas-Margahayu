@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    
    <!-- Header Page -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Edit Data Siswa TA</h2>
            <p class="text-xs text-slate-500 mt-1">Perbarui profil, kelas, atau jurusan untuk siswa {{ $siswa->name }}.</p>
        </div>
        <a href="{{ route('admin.siswa.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition flex items-center gap-2">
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

    <!-- Form Edit Siswa -->
    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-200">
        <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- NIS Siswa -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">NIS (Nomor Induk Siswa) <span class="text-rose-500">*</span></label>
                    <input type="text" name="nis_nip" value="{{ old('nis_nip', $siswa->nis_nip) }}" placeholder="Masukkan NIS resmi" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap Siswa <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $siswa->name) }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>

                <!-- Kelas -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kelas <span class="text-rose-500">*</span></label>
                    <input type="text" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" placeholder="Contoh: XII PPLG 1 / XII TMO 2" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Kelamin <span class="text-rose-500">*</span></label>
                    <select name="jenis_kelamin" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <!-- Jurusan / Keahlian -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jurusan / Kompetensi Keahlian <span class="text-rose-500">*</span></label>
                    <select name="jurusan" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <option value="Teknik Mesin & Otomotif" {{ old('jurusan', $siswa->jurusan) == 'Teknik Mesin & Otomotif' ? 'selected' : '' }}>Teknik Mesin &amp; Otomotif</option>
                        <option value="Pengembangan Perangkat Lunak dan Gim" {{ in_array(old('jurusan', $siswa->jurusan), ['Pengembangan Perangkat Lunak dan Gim', 'PPLG', 'RPL']) ? 'selected' : '' }}>Pengembangan Perangkat Lunak dan Gim (PPLG)</option>
                    </select>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $siswa->email) }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>

                <!-- Password Baru (Opsional) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password Baru <span class="text-slate-400 font-normal">(Kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Konfirmasi Password Baru -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password baru" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.siswa.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/20 transition">Perbarui Data Siswa</button>
            </div>
        </form>
    </div>

</div>
@endsection