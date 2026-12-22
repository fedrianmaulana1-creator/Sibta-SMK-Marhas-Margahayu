<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\BimbinganBooking;
use App\Models\BimbinganLog;
use App\Models\JudulTa;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SiswaDashboardController extends Controller
{
    public function index()
    {
        $siswa = Auth::user();
        $guruPembimbing = $siswa->guru_pembimbing_id
            ? User::find($siswa->guru_pembimbing_id)
            : null;

        $judulTa = JudulTa::where('siswa_id', $siswa->id)
            ->latest()
            ->first();

        $judulAcc = JudulTa::where('siswa_id', $siswa->id)
            ->where('status', 'disetujui')
            ->exists();

        $bookingTerdekat = BimbinganBooking::where('siswa_id', $siswa->id)
            ->where('status', 'disetujui')
            ->whereHas('schedule', function ($q) {
                $q->whereDate('tanggal', '>=', now()->toDateString());
            })
            ->with('schedule')
            ->first();

        $bookingCount = BimbinganBooking::where('siswa_id', $siswa->id)
            ->whereIn('status', ['disetujui', 'selesai'])
            ->count();

        $revisiTerbaru = BimbinganLog::where('siswa_id', $siswa->id)
            ->latest('tanggal_bimbingan')
            ->take(3)
            ->get();

        $totalLog = BimbinganLog::where('siswa_id', $siswa->id)->count();
        $selesaiTaLog = BimbinganLog::where('siswa_id', $siswa->id)
            ->where('status_kemajuan', 'Selesai TA')
            ->exists();

        $siapSidang = (bool) ($siswa->is_siap_sidang || $selesaiTaLog);

        $persen = 0;
        if ($judulAcc) $persen += 25;
        if ($bookingCount > 0) $persen += 25;
        if ($totalLog > 0) $persen += 25;
        if ($siapSidang) $persen = 100;

        $progress = [
            'judul_acc'     => $judulAcc,
            'booking_count' => $bookingCount,
            'log_count'     => $totalLog,
            'siap_sidang'   => $siapSidang,
            'persen'        => $persen,
        ];

        $pengumumanList = Pengumuman::where('is_active', true)
            ->whereIn('target_role', ['semua', 'siswa'])
            ->latest()
            ->get();

        return view('siswa.dashboard', compact(
            'siswa',
            'guruPembimbing',
            'judulTa',
            'bookingTerdekat',
            'revisiTerbaru',
            'progress',
            'pengumumanList'
        ));
    }
}