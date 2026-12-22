<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbinganLog;
use App\Models\JudulTa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlottingController extends Controller
{
    public function index(Request $request)
    {
        $jurusan = $request->input('jurusan');
        $search  = $request->input('search');
        $siswasTanpaPembimbing = User::where('role', 'siswa')
            ->whereNull('guru_pembimbing_id')
            ->when($jurusan, function ($query, $jurusan) {
                return $query->where('jurusan', $jurusan);
            })
            ->orderBy('jurusan')
            ->orderBy('kelas')
            ->orderBy('name')
            ->get();

        $gurus = User::where('role', 'guru')
            ->withCount(['siswaBimbingan' => function ($query) {
                $query->where('role', 'siswa');
            }])
            ->orderBy('jurusan')
            ->orderBy('name')
            ->get();

        $siswasSudahPlotting = User::where('role', 'siswa')
            ->whereNotNull('guru_pembimbing_id')
            ->with('pembimbing')
            ->when($jurusan, function ($query, $jurusan) {
                return $query->where('jurusan', $jurusan);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nis_nip', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%")
                      ->orWhereHas('pembimbing', function ($qGuru) use ($search) {
                          $qGuru->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->orderBy('jurusan')
            ->orderBy('kelas')
            ->orderBy('name')
            ->get();

        return view('admin.plotting.index', compact('siswasTanpaPembimbing', 'gurus', 'siswasSudahPlotting'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'guru_id'  => 'required|exists:users,id',
        ]);

        $siswa = User::findOrFail($request->siswa_id);
        $guru  = User::findOrFail($request->guru_id);
        if ($siswa->role !== 'siswa' || $guru->role !== 'guru') {
            return back()->with('error', 'Penugasan tidak valid. Pastikan memilih Siswa dan Guru yang benar.');
        }

        $jumlahBimbinganSaatIni = User::where('role', 'siswa')
            ->where('guru_pembimbing_id', $guru->id)
            ->count();
        $maksKuota = $guru->kuota_bimbingan ?? 10;

        if ($jumlahBimbinganSaatIni >= $maksKuota) {    
            return back()->with('error', "Gagal! Guru {$guru->name} telah mencapai batas maksimum kuota bimbingan ({$maksKuota} siswa).");
        }

        DB::transaction(function () use ($siswa, $guru) {
            $siswa->guru_pembimbing_id = $guru->id;
            $siswa->save();

            JudulTa::where('siswa_id', $siswa->id)->update([
                'guru_id' => $guru->id,
            ]);
            BimbinganLog::where('siswa_id', $siswa->id)->update([
                'guru_id' => $guru->id,
            ]);
        });

        return redirect()->route('admin.plotting.index')->with('success', "Berhasil menetapkan {$guru->name} sebagai pembimbing untuk siswa {$siswa->name}.");
    }

    public function destroy($id)
    {
        $siswa = User::where('role', 'siswa')->findOrFail($id);

        DB::transaction(function () use ($siswa) {
            $siswa->guru_pembimbing_id = null;
            $siswa->save();

            JudulTa::where('siswa_id', $siswa->id)->update([
                'guru_id' => null,
            ]);
        });

        return redirect()->route('admin.plotting.index')->with('success', 'Penugasan pembimbing berhasil dihapus/dilepas.');
    }
}
