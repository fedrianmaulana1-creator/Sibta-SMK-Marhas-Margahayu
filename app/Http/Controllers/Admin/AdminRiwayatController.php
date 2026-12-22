<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbinganLog;
use App\Models\User;
use Illuminate\Http\Request;

class AdminRiwayatController extends Controller
{
    public function index(Request $request)
    {
        $guruId  = $request->input('guru_id');
        $jurusan = $request->input('jurusan');
        $status  = $request->input('status');
        $search  = $request->input('search');
        $tanggal = $request->input('tanggal');

        $gurus = User::where('role', 'guru')
            ->orderBy('name')
            ->get();

        $logs = BimbinganLog::with(['siswa', 'guru'])
            ->when($guruId, function ($query, $guruId) {
                return $query->where('guru_id', $guruId);
            })
            ->when($jurusan, function ($query, $jurusan) {
                return $query->whereHas('siswa', function ($q) use ($jurusan) {
                    $q->where('jurusan', $jurusan);
                });
            })
            ->when($status, function ($query, $status) {
                if ($status === 'sudah_diperbaiki') {
                    return $query->where('is_diperbaiki_siswa', true);
                }
                if ($status === 'belum_diperbaiki') {
                    return $query->where(function ($q) {
                        $q->where('is_diperbaiki_siswa', false)
                          ->orWhereNull('is_diperbaiki_siswa');
                    });
                }
                return $query->where('status_kemajuan', $status);
            })
            ->when($tanggal, function ($query, $tanggal) {
                return $query->where('tanggal_bimbingan', $tanggal);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('bab_bimbingan', 'like', "%{$search}%")
                      ->orWhere('catatan_revisi', 'like', "%{$search}%")
                      ->orWhereHas('siswa', function ($sq) use ($search) {
                          $sq->where('name', 'like', "%{$search}%")
                            ->orWhere('nis_nip', 'like', "%{$search}%")
                            ->orWhere('kelas', 'like', "%{$search}%");
                      });
                });
            })
            ->latest('tanggal_bimbingan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.riwayat.index', compact('logs', 'gurus', 'guruId', 'jurusan', 'status', 'search', 'tanggal'));
    }

    public function destroy(string $id)
    {
        $log = BimbinganLog::findOrFail($id);
        $log->delete();

        return redirect()->route('admin.riwayat.index')->with('success', 'Data riwayat bimbingan & catatan revisi berhasil dihapus oleh Administrator.');
    }
}
