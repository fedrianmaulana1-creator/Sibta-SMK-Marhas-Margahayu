<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbinganBooking;
use App\Models\JudulTa;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = User::where('role', 'siswa')->count();
        $siswaSudahPlotting = User::where('role', 'siswa')
            ->whereNotNull('guru_pembimbing_id')
            ->count();
        $siswaBelumPlotting = User::where('role', 'siswa')
            ->whereNull('guru_pembimbing_id')
            ->count();

        $totalGuru = User::where('role', 'guru')->count();

        $siswaTmo = User::where('role', 'siswa')->where('jurusan', 'Teknik Mesin & Otomotif')->count();
        $guruTmo  = User::where('role', 'guru')->where('jurusan', 'Teknik Mesin & Otomotif')->count();

        $siswaPplg = User::where('role', 'siswa')->where('jurusan', 'Pengembangan Perangkat Lunak dan Gim')->count();
        $guruPplg  = User::where('role', 'guru')->where('jurusan', 'Pengembangan Perangkat Lunak dan Gim')->count();

        $totalJudulTA = JudulTa::count();
        $judulDisetujui = JudulTa::whereIn('status', ['disetujui', 'siap_sidang'])->count();
        $judulMenunggu = JudulTa::where('status', 'menunggu')->count();

        $siswaDariUser = User::where('role', 'siswa')
            ->where(function ($q) {
                if (Schema::hasColumn('users', 'is_siap_sidang')) {
                    $q->orWhere('is_siap_sidang', true);
                }
                if (Schema::hasColumn('users', 'status_sidang')) {
                    $q->orWhere('status_sidang', 'siap_sidang');
                }
            })
            ->pluck('id');

        $siswaDariJudul = JudulTa::where('status', 'siap_sidang')->pluck('siswa_id');

        $siswaSiapSidang = $siswaDariUser->merge($siswaDariJudul)->unique()->count();

        $totalBooking = BimbinganBooking::count();
        $bookingMenunggu = BimbinganBooking::where('status', 'menunggu')->count();

        $recentBookings = BimbinganBooking::with(['siswa', 'schedule.guru'])
            ->latest()
            ->take(5)
            ->get();

        $recentJuduls = JudulTa::with(['siswa', 'guru'])
            ->latest()
            ->take(5)
            ->get();

        $pengumumanList = Pengumuman::latest()->get();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'siswaSiapSidang',
            'totalGuru',
            'siswaSudahPlotting',
            'siswaBelumPlotting',
            'totalJudulTA',
            'judulDisetujui',
            'judulMenunggu',
            'totalBooking',
            'bookingMenunggu',
            'siswaTmo',
            'guruTmo',
            'siswaPplg',
            'guruPplg',
            'recentBookings',
            'recentJuduls',
            'pengumumanList'
        ));
    }
}