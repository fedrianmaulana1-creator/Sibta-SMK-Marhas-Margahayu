<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SiswaManagementController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $jurusan = $request->input('jurusan');

        $siswas = User::where('role', 'siswa')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nis_nip', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%")
                      ->orWhere('jurusan', 'like', "%{$search}%");
                });
            })
            ->when($jurusan, function ($query, $jurusan) {
                return $query->where('jurusan', $jurusan);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.siswa.index', compact('siswas'));
    }

    public function create()
    {
        return view('admin.siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|string|email:rfc,dns|max:255|unique:users,email',
            'nis_nip'       => 'required|string|max:50|unique:users,nis_nip',
            'kelas'         => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'jurusan'       => 'required|string|max:100',
            'password'      => 'required|string|min:8|confirmed',
        ], [
            'email.email'        => 'Format email tidak valid atau domain email tidak ditemukan.',
            'email.unique'       => 'Email tersebut sudah terdaftar.',
            'nis_nip.unique'     => 'NIS tersebut sudah terdaftar.',
            'password.min'       => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password pertama.',
        ]);

        User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'nis_nip'           => $request->nis_nip,
            'kelas'             => $request->kelas,
            'jenis_kelamin'     => $request->jenis_kelamin,
            'jurusan'           => $request->jurusan,
            'role'              => 'siswa',
            'email_verified_at' => now(),
            'password'          => Hash::make($request->password),
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa berhasil ditambahkan!');
    }

    public function edit(User $siswa)
    {
        return view('admin.siswa.edit', compact('siswa'));
    }

    public function update(Request $request, User $siswa)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|string|email:rfc,dns|max:255|unique:users,email,' . $siswa->id,
            'nis_nip'       => 'required|string|max:50|unique:users,nis_nip,' . $siswa->id,
            'kelas'         => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'jurusan'       => 'required|string|max:100',
            'password'      => 'nullable|string|min:8|confirmed',
        ], [
            'email.email'        => 'Format email tidak valid atau domain email tidak ditemukan.',
            'email.unique'       => 'Email tersebut sudah digunakan oleh pengguna lain.',
            'nis_nip.unique'     => 'NIS tersebut sudah digunakan oleh siswa lain.',
            'password.min'       => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password pertama.',
        ]);

        $data = [
            'name'          => $request->name,
            'email'         => $request->email,
            'nis_nip'       => $request->nis_nip,
            'kelas'         => $request->kelas,
            'jenis_kelamin' => $request->jenis_kelamin,
            'jurusan'       => $request->jurusan,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $siswa->update($data);

        return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa berhasil diperbarui!');
    }

    public function destroy(User $siswa)
    {
        $siswa->delete();
        return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa berhasil dihapus!');
    }
}
