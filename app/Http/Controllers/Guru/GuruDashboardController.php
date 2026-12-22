<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\BimbinganBooking;
use App\Models\BimbinganLog;
use App\Models\BimbinganSchedule;
use App\Models\JudulTa;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GuruDashboardController extends Controller
{
    public function index()
    {
        $guruId = Auth::id();

        $totalSiswa = User::where('role', 'siswa')
            ->where('guru_pembimbing_id', $guruId)
            ->count();

        $siswaIds = User::where('role', 'siswa')
            ->where('guru_pembimbing_id', $guruId)
            ->pluck('id');

        $siswaSiapSidang = User::whereIn('id', $siswaIds)
            ->where(function ($q) use ($guruId) {
                $q->where('is_siap_sidang', true)
                  ->orWhereIn('id', function ($sub) use ($guruId) {
                      $sub->select('siswa_id')
                          ->from('bimbingan_logs')
                          ->where('guru_id', $guruId)
                          ->where('status_kemajuan', 'Selesai TA');
                  });
            })
            ->count();

        $pengajuanJudulPending = JudulTa::whereIn('siswa_id', $siswaIds)
            ->where('status', 'menunggu')
            ->count();

        $bookingPending = BimbinganBooking::whereHas('schedule', fn ($q) => $q->where('guru_id', $guruId))
            ->where('status', 'menunggu')
            ->count();

        $revisiDiperbaikiCount = BimbinganLog::where('guru_id', $guruId)
            ->where('status_kemajuan', 'Perlu Revisi')
            ->where('is_diperbaiki_siswa', true)
            ->count();

        $totalPerluRevisi = BimbinganLog::where('guru_id', $guruId)
            ->where('status_kemajuan', 'Perlu Revisi')
            ->count();

        $jadwalHariIni = BimbinganSchedule::where('guru_id', $guruId)
            ->whereDate('tanggal', now()->toDateString())
            ->with(['bookings' => function ($q) {
                $q->whereIn('status', ['disetujui', 'selesai', 'menunggu'])
                  ->with('siswa');
            }])
            ->orderBy('jam_mulai')
            ->get();

        $bookingMasuk = BimbinganBooking::whereHas('schedule', fn ($q) => $q->where('guru_id', $guruId))
            ->where('status', 'menunggu')
            ->with(['siswa', 'schedule'])
            ->latest()
            ->take(10)
            ->get();

        $jumlahPeminatPerJadwal = $bookingMasuk->groupBy('schedule_id')->map->count();

        $revisiTerbaru = BimbinganLog::where('guru_id', $guruId)
            ->with('siswa')
            ->orderByDesc('is_diperbaiki_siswa')
            ->latest('updated_at')
            ->take(5)
            ->get();

        $pengumumanList = Pengumuman::where('is_active', true)
            ->whereIn('target_role', ['semua', 'guru'])
            ->latest()
            ->get();

        return view('guru.dashboard', compact(
            'totalSiswa',
            'siswaSiapSidang',
            'pengajuanJudulPending',
            'bookingPending',
            'revisiDiperbaikiCount',
            'totalPerluRevisi',
            'jadwalHariIni',
            'bookingMasuk',
            'jumlahPeminatPerJadwal',
            'revisiTerbaru',
            'pengumumanList'
        ));
    }
}