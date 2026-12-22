<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $role    = $request->input('role');
        $jurusan = $request->input('jurusan');

        $users = User::when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('nis_nip', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%")
                      ->orWhere('jurusan', 'like', "%{$search}%");
                });
            })
            ->when($role, function ($query, $role) {
                return $query->where('role', $role);
            })
            ->when($jurusan, function ($query, $jurusan) {
                return $query->where('jurusan', $jurusan);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|string|email:rfc,dns|max:255|unique:users,email',
            'nis_nip'         => 'nullable|string|max:50|unique:users,nis_nip',
            'role'            => 'required|in:admin,guru,siswa',
            'password'        => 'required|string|min:8|confirmed',
            'kelas'           => 'exclude_unless:role,siswa|required|string|max:50',
            'jenis_kelamin'   => 'exclude_unless:role,siswa|required|in:Laki-laki,Perempuan',
            'jurusan'         => 'exclude_unless:role,siswa,guru|required|in:Teknik Mesin & Otomotif,Pengembangan Perangkat Lunak dan Gim',
            'kuota_bimbingan' => 'exclude_unless:role,guru|nullable|integer|min:1',
        ], [
            'email.email'        => 'Format email tidak valid atau domain email tidak ditemukan.',
            'email.unique'       => 'Email tersebut sudah terdaftar.',
            'password.min'       => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password pertama.',
        ]);

        User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'nis_nip'           => $request->nis_nip ?: null,
            'role'              => $request->role,
            'password'          => Hash::make($request->password),
            'kelas'             => $request->role === 'siswa' ? $request->kelas : null,
            'jenis_kelamin'     => $request->role === 'siswa' ? $request->jenis_kelamin : null,
            'jurusan'           => in_array($request->role, ['siswa', 'guru']) ? $request->jurusan : null,
            'kuota_bimbingan'   => $request->role === 'guru' ? ($request->kuota_bimbingan ?? 10) : 0,
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|string|email:rfc,dns|max:255|unique:users,email,' . $user->id,
            'nis_nip'         => 'nullable|string|max:50|unique:users,nis_nip,' . $user->id,
            'role'            => 'required|in:admin,guru,siswa',
            'password'        => 'nullable|string|min:8|confirmed',
            'kelas'           => 'exclude_unless:role,siswa|required|string|max:50',
            'jenis_kelamin'   => 'exclude_unless:role,siswa|required|in:Laki-laki,Perempuan',
            'jurusan'         => 'exclude_unless:role,siswa,guru|required|in:Teknik Mesin & Otomotif,Pengembangan Perangkat Lunak dan Gim',
            'kuota_bimbingan' => 'exclude_unless:role,guru|nullable|integer|min:1',
        ], [
            'email.email'        => 'Format email tidak valid atau domain email tidak ditemukan.',
            'email.unique'       => 'Email tersebut sudah digunakan oleh pengguna lain.',
            'password.min'       => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password pertama.',
        ]);

        $user->name            = $request->name;
        $user->email           = $request->email;
        $user->nis_nip         = $request->nis_nip ?: null;
        $user->role            = $request->role;
        $user->kelas           = $request->role === 'siswa' ? $request->kelas : null;
        $user->jenis_kelamin   = $request->role === 'siswa' ? $request->jenis_kelamin : null;
        $user->jurusan         = in_array($request->role, ['siswa', 'guru']) ? $request->jurusan : null;
        $user->kuota_bimbingan = $request->role === 'guru' ? ($request->kuota_bimbingan ?? 10) : 0;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
