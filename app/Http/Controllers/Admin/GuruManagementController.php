<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruManagementController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $jurusan = $request->input('jurusan');

        $gurus = User::where('role', 'guru')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nis_nip', 'like', "%{$search}%")
                      ->orWhere('jurusan', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($jurusan, function ($query, $jurusan) {
                return $query->where('jurusan', $jurusan);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|string|email:rfc,dns|max:255|unique:users,email',
            'nis_nip'         => 'required|string|max:50|unique:users,nis_nip',
            'jurusan'         => 'required|in:Teknik Mesin & Otomotif,Pengembangan Perangkat Lunak dan Gim',
            'kuota_bimbingan' => 'required|integer|min:1',
            'password'        => 'required|string|min:8|confirmed',
        ], [
            'email.email'        => 'Format email tidak valid atau domain email tidak ditemukan.',
            'email.unique'       => 'Email tersebut sudah terdaftar.',
            'nis_nip.unique'     => 'NIP tersebut sudah terdaftar.',
            'password.min'       => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password pertama.',
        ]);

        User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'nis_nip'           => $request->nis_nip,
            'jurusan'           => $request->jurusan,
            'role'              => 'guru',
            'kuota_bimbingan'   => $request->kuota_bimbingan,
            'email_verified_at' => now(),
            'password'          => Hash::make($request->password),
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Data Guru berhasil ditambahkan!');
    }

    public function edit(User $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, User $guru)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|string|email:rfc,dns|max:255|unique:users,email,' . $guru->id,
            'nis_nip'         => 'required|string|max:50|unique:users,nis_nip,' . $guru->id,
            'jurusan'         => 'required|in:Teknik Mesin & Otomotif,Pengembangan Perangkat Lunak dan Gim',
            'kuota_bimbingan' => 'required|integer|min:1',
            'password'        => 'nullable|string|min:8|confirmed',
        ], [
            'email.email'        => 'Format email tidak valid atau domain email tidak ditemukan.',
            'email.unique'       => 'Email tersebut sudah digunakan oleh pengguna lain.',
            'nis_nip.unique'     => 'NIP tersebut sudah digunakan oleh guru lain.',
            'password.min'       => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password pertama.',
        ]);

        $data = [
            'name'            => $request->name,
            'email'           => $request->email,
            'nis_nip'         => $request->nis_nip,
            'jurusan'         => $request->jurusan,
            'kuota_bimbingan' => $request->kuota_bimbingan,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $guru->update($data);

        return redirect()->route('admin.guru.index')->with('success', 'Data Guru berhasil diperbarui!');
    }

    public function destroy(User $guru)
    {
        $guru->delete();
        return redirect()->route('admin.guru.index')->with('success', 'Data Guru berhasil dihapus!');
    }
}
