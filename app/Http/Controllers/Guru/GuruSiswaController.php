<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\BimbinganLog;
use App\Models\BimbinganBooking;
use App\Models\JudulTa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruSiswaController extends Controller
{
    private array $babWajib = [
        'BAB 1 Pendahuluan',
        'BAB 2 Landasan Teori',
        'BAB 3 Perancangan/Metode',
        'BAB 4 Hasil & Pembahasan',
        'BAB 5 Penutup & Kesimpulan',
    ];

    public function index(Request $request)
    {
        $guruId = Auth::id();
        $search = $request->input('search');

        $siswaList = User::where('role', 'siswa')
            ->where('guru_pembimbing_id', $guruId)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nis_nip', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%")
                      ->orWhere('jurusan', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $siswaList->getCollection()->transform(function ($siswa) use ($guruId) {
            $judulAcc = JudulTa::where('siswa_id', $siswa->id)
                ->where('status', 'disetujui')
                ->exists();

            $bookingSelesai = BimbinganBooking::where('siswa_id', $siswa->id)
                ->whereHas('schedule', fn ($q) => $q->where('guru_id', $guruId))
                ->whereIn('status', ['disetujui', 'selesai'])
                ->count();

            $logCount = BimbinganLog::where('siswa_id', $siswa->id)
                ->where('guru_id', $guruId)
                ->count();

            $accBabCount = BimbinganLog::where('siswa_id', $siswa->id)
                ->where('guru_id', $guruId)
                ->whereIn('bab_bimbingan', $this->babWajib)
                ->whereIn('status_kemajuan', ['ACC Bab', 'Selesai TA'])
                ->pluck('bab_bimbingan')
                ->unique()
                ->count();

            $selesaiTaLog = BimbinganLog::where('siswa_id', $siswa->id)
                ->where('guru_id', $guruId)
                ->where('status_kemajuan', 'Selesai TA')
                ->exists();

            $siapSidang = (bool) ($siswa->is_siap_sidang || $selesaiTaLog);

            $persen = 0;
            if ($judulAcc) $persen += 25;
            if ($bookingSelesai > 0) $persen += 25;
            if ($logCount > 0) $persen += 25;
            if ($siapSidang) $persen = 100;

            $siswa->progress_data = [
                'judul_acc'     => $judulAcc,
                'booking_count' => $bookingSelesai,
                'log_count'     => $logCount,
                'acc_bab_count' => $accBabCount,
                'siap_sidang'   => $siapSidang,
                'persen'        => $persen,
            ];

            return $siswa;
        });

        return view('guru.siswa.index', compact('siswaList'));
    }

    public function show(string $id)
    {
        $guruId = Auth::id();

        $siswa = User::where('role', 'siswa')
            ->where('guru_pembimbing_id', $guruId)
            ->findOrFail($id);

        $judulTa = JudulTa::where('siswa_id', $siswa->id)
            ->latest()
            ->first();

        $judulAcc = JudulTa::where('siswa_id', $siswa->id)
            ->where('status', 'disetujui')
            ->first();

        $bookings = BimbinganBooking::where('siswa_id', $siswa->id)
            ->whereHas('schedule', fn ($q) => $q->where('guru_id', $guruId))
            ->with('schedule')
            ->latest()
            ->get();

        $bookingAktifCount = $bookings->whereIn('status', ['disetujui', 'selesai'])->count();

        $riwayatBimbingan = BimbinganLog::where('siswa_id', $siswa->id)
            ->where('guru_id', $guruId)
            ->latest('tanggal_bimbingan')
            ->get();

        $accBabCount = $riwayatBimbingan
            ->whereIn('bab_bimbingan', $this->babWajib)
            ->whereIn('status_kemajuan', ['ACC Bab', 'Selesai TA'])
            ->pluck('bab_bimbingan')
            ->unique()
            ->count();

        $selesaiTaLog = $riwayatBimbingan->where('status_kemajuan', 'Selesai TA')->isNotEmpty();
        $siapSidang = (bool) ($siswa->is_siap_sidang || $selesaiTaLog);

        $persen = 0;
        if ($judulAcc) $persen += 25;
        if ($bookingAktifCount > 0) $persen += 25;
        if ($riwayatBimbingan->count() > 0) $persen += 25;
        if ($siapSidang) $persen = 100;

        $progress = [
            'judul_acc'     => (bool) $judulAcc,
            'booking_count' => $bookingAktifCount,
            'log_count'     => $riwayatBimbingan->count(),
            'acc_bab_count' => $accBabCount,
            'siap_sidang'   => $siapSidang,
            'persen'        => $persen,
        ];

        return view('guru.siswa.show', compact('siswa', 'judulTa', 'judulAcc', 'bookings', 'riwayatBimbingan', 'progress'));
    }

    public function toggleSiapSidang(string $id)
    {
        $guruId = Auth::id();

        $siswa = User::where('role', 'siswa')
            ->where('guru_pembimbing_id', $guruId)
            ->findOrFail($id);

        $hasSelesaiTaLog = BimbinganLog::where('siswa_id', $siswa->id)
            ->where('guru_id', $guruId)
            ->where('status_kemajuan', 'Selesai TA')
            ->exists();

        $sedangSiapSidang = (bool) ($siswa->is_siap_sidang || $hasSelesaiTaLog);

        if ($sedangSiapSidang) {
            $siswa->forceFill(['is_siap_sidang' => false])->save();

            BimbinganLog::where('siswa_id', $siswa->id)
                ->where('guru_id', $guruId)
                ->where('status_kemajuan', 'Selesai TA')
                ->update(['status_kemajuan' => 'ACC Bab']);

            return back()->with('success', "Status Siap Sidang untuk {$siswa->name} berhasil dibatalkan.");
        }

        $accBabCount = BimbinganLog::where('siswa_id', $siswa->id)
            ->where('guru_id', $guruId)
            ->whereIn('bab_bimbingan', $this->babWajib)
            ->whereIn('status_kemajuan', ['ACC Bab', 'Selesai TA'])
            ->pluck('bab_bimbingan')
            ->unique()
            ->count();

        if ($accBabCount < count($this->babWajib)) {
            return back()->with(
                'error',
                "Tidak dapat menandai Siap Sidang! Baru {$accBabCount} dari 5 bab wajib (BAB 1–5) yang di-ACC."
            );
        }

        $siswa->forceFill(['is_siap_sidang' => true])->save();

        BimbinganLog::where('siswa_id', $siswa->id)
            ->where('guru_id', $guruId)
            ->where('bab_bimbingan', 'BAB 5 Penutup & Kesimpulan')
            ->update(['status_kemajuan' => 'Selesai TA']);

        return back()->with('success', "Siswa {$siswa->name} berhasil ditandai SIAP SIDANG.");
    }
}
