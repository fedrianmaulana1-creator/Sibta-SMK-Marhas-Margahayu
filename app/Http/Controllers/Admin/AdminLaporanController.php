<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbinganBooking;
use App\Models\BimbinganLog;
use App\Models\JudulTa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminLaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate =$request->input('start_date');
        $endDate   =$request->input('end_date');
        $jurusan   =$request->input('jurusan');

        $totalSiswa = User::where('role', 'siswa')
            ->when($jurusan, fn($q) => $q->where('jurusan',$jurusan))
            ->count();

        $totalGuru = User::where('role', 'guru')
            ->when($jurusan, fn($q) => $q->where('jurusan',$jurusan))
            ->count();

        $siswaIdsSiapSidangJudul = JudulTa::where('status', 'siap_sidang')
            ->when($jurusan, function ($q) use ($jurusan) {
                return $q->whereHas('siswa', fn($sq) => $sq->where('jurusan',$jurusan));
            })
            ->pluck('siswa_id')
            ->toArray();

        $hasStatusSidang = Schema::hasColumn('users', 'status_sidang');$hasIsSiapSidang = Schema::hasColumn('users', 'is_siap_sidang');

        $siswaSiapSidang = User::where('role', 'siswa')
            ->when($jurusan, fn($q) => $q->where('jurusan',$jurusan))
            ->where(function ($q) use ($siswaIdsSiapSidangJudul, $hasStatusSidang,$hasIsSiapSidang) {
                $q->whereIn('id',$siswaIdsSiapSidangJudul);
                if ($hasStatusSidang) {$q->orWhere('status_sidang', 'siap_sidang');
                }
                if ($hasIsSiapSidang) {$q->orWhere('is_siap_sidang', true);
                }
            })
            ->count();

        $judulBaseQuery = JudulTa::when($jurusan, function ($q) use ($jurusan) {
                return $q->whereHas('siswa', fn($sq) => $sq->where('jurusan',$jurusan));
            })
            ->when($startDate, fn($q) => $q->whereDate('created_at', '>=',$startDate))
            ->when($endDate, fn($q) => $q->whereDate('created_at', '<=',$endDate));

        $totalJudul = (clone$judulBaseQuery)->count();

        $judulDisetujui = (clone$judulBaseQuery)
            ->whereIn('status', ['disetujui', 'siap_sidang'])
            ->count();

        $totalBooking = BimbinganBooking::when($jurusan, function ($q) use ($jurusan) {
                return $q->whereHas('siswa', fn($sq) => $sq->where('jurusan',$jurusan));
            })
            ->when($startDate, fn($q) => $q->whereDate('created_at', '>=',$startDate))
            ->when($endDate, fn($q) => $q->whereDate('created_at', '<=',$endDate))
            ->count();

        $totalRiwayat = BimbinganLog::when($jurusan, function ($q) use ($jurusan) {
                return $q->whereHas('siswa', fn($sq) => $sq->where('jurusan',$jurusan));
            })
            ->when($startDate, fn($q) => $q->whereDate('tanggal_bimbingan', '>=',$startDate))
            ->when($endDate, fn($q) => $q->whereDate('tanggal_bimbingan', '<=',$endDate))
            ->count();

        $siswas = User::where('role', 'siswa')
            ->when($jurusan, fn($q) => $q->where('jurusan',$jurusan))
            ->with('pembimbing')
            ->orderBy('jurusan')
            ->orderBy('kelas')
            ->orderBy('name')
            ->paginate(15);

        $siswaIds =$siswas->pluck('id');

        $judulPerSiswa = JudulTa::whereIn('siswa_id',$siswaIds)
            ->latest()
            ->get()
            ->unique('siswa_id')
            ->keyBy('siswa_id');

        $jumlahBimbinganPerSiswa = BimbinganLog::whereIn('siswa_id',$siswaIds)
            ->when($startDate, fn($q) => $q->whereDate('tanggal_bimbingan', '>=',$startDate))
            ->when($endDate, fn($q) => $q->whereDate('tanggal_bimbingan', '<=',$endDate))
            ->selectRaw('siswa_id, COUNT(*) as total')
            ->groupBy('siswa_id')
            ->pluck('total', 'siswa_id');

        return view('admin.laporan.index', compact(
            'totalSiswa',
            'totalGuru',
            'siswaSiapSidang',
            'totalJudul',
            'judulDisetujui',
            'totalBooking',
            'totalRiwayat',
            'siswas',
            'judulPerSiswa',
            'jumlahBimbinganPerSiswa',
            'startDate',
            'endDate',
            'jurusan'
        ));
    }
}