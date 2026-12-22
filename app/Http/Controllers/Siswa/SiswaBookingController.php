<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\BimbinganBooking;
use App\Models\BimbinganLog;
use App\Models\BimbinganSchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SiswaBookingController extends Controller
{
    private function cekSiapSidang($siswa): bool
    {
        if (
            !empty($siswa->is_siap_sidang) ||
            !empty($siswa->siap_sidang) ||
            in_array(strtolower(trim((string) ($siswa->status_sidang ?? ''))), ['siap_sidang', 'siap sidang', '1', 'true']) ||
            in_array(strtolower(trim((string) ($siswa->status_bimbingan ?? ''))), ['siap_sidang', 'siap sidang'])
        ) {
            return true;
        }

        foreach (['judul_tas', 'judul_ta', 'pengajuan_juduls'] as $table) {
            if (Schema::hasTable($table)) {
                $siapDiJudul = DB::table($table)
                    ->where('siswa_id', $siswa->id)
                    ->where(function ($q) use ($table) {
                        if (Schema::hasColumn($table, 'status')) {
                            $q->orWhere('status', 'like', '%siap%sidang%')
                              ->orWhere('status', 'acc_sidang');
                        }
                        if (Schema::hasColumn($table, 'is_siap_sidang')) {
                            $q->orWhere('is_siap_sidang', true);
                        }
                    })
                    ->exists();

                if ($siapDiJudul) {
                    return true;
                }
            }
        }

        return BimbinganLog::where('siswa_id', $siswa->id)
            ->where(function ($q) {
                $q->where('status_kemajuan', 'Selesai TA')
                  ->orWhere('status_kemajuan', 'like', '%siap%sidang%')
                  ->orWhere('bab_bimbingan', 'like', '%Siap Sidang%');
            })
            ->exists();
    }

    private function cekBookingAktif(int $siswaId): bool
    {
        return BimbinganBooking::where('siswa_id', $siswaId)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->exists();
    }

    public function index()
    {
        $siswa = Auth::user();
        $guruId = $siswa->guru_pembimbing_id;

        $isSiapSidang = $this->cekSiapSidang($siswa);
        $hasActiveBooking = $this->cekBookingAktif($siswa->id);

        $availableSchedules = collect();
        if ($guruId) {
            $jadwalCek = BimbinganSchedule::where('guru_id', $guruId)
                ->where('status', 'tersedia')
                ->get();

            foreach ($jadwalCek as $item) {
                $waktuSelesai = Carbon::parse($item->tanggal . ' ' . substr($item->jam_selesai, 0, 5));
                if ($waktuSelesai->isPast()) {
                    $item->update(['status' => 'selesai']);
                }
            }

            $availableSchedules = BimbinganSchedule::where('guru_id', $guruId)
                ->with('bookings')
                ->where('status', 'tersedia')
                ->whereDate('tanggal', '>=', now()->format('Y-m-d'))
                ->orderBy('tanggal', 'asc')
                ->orderBy('jam_mulai', 'asc')
                ->get()
                ->filter(function ($schedule) {
                    $waktuMulai = Carbon::parse($schedule->tanggal . ' ' . substr($schedule->jam_mulai, 0, 5));
                    if ($waktuMulai->isPast()) {
                        return false;
                    }

                    $disetujui = $schedule->bookings->where('status', 'disetujui')->count();
                    return $disetujui < ($schedule->kuota ?? 1);
                });
        }

        $myBookings = BimbinganBooking::where('siswa_id', $siswa->id)
            ->with(['schedule.guru'])
            ->latest()
            ->paginate(10);

        return view('siswa.booking.index', compact(
            'siswa',
            'availableSchedules',
            'myBookings',
            'isSiapSidang',
            'hasActiveBooking'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'schedule_id'   => 'required|exists:bimbingan_schedules,id',
            'catatan_siswa' => 'nullable|string|max:500',
        ]);

        $siswaId = Auth::id();

        $errorMessage = DB::transaction(function () use ($request, $siswaId) {
            $siswa = User::where('id', $siswaId)->lockForUpdate()->firstOrFail();

            if (!$siswa->guru_pembimbing_id) {
                return 'Anda belum memiliki Guru Pembimbing.';
            }

            if ($this->cekSiapSidang($siswa)) {
                return 'Anda sudah dinyatakan Siap Sidang dan tidak perlu memesan jadwal bimbingan lagi.';
            }

            if ($this->cekBookingAktif($siswa->id)) {
                return 'Anda masih memiliki jadwal bimbingan aktif. Selesaikan atau batalkan booking sebelumnya terlebih dahulu.';
            }

            $schedule = BimbinganSchedule::where('id', $request->schedule_id)
                ->where('guru_id', $siswa->guru_pembimbing_id)
                ->where('status', 'tersedia')
                ->lockForUpdate()
                ->first();

            if (!$schedule) {
                return 'Slot jadwal tidak tersedia atau sudah penuh.';
            }

            $waktuMulai = Carbon::parse($schedule->tanggal . ' ' . substr($schedule->jam_mulai, 0, 5));
            if ($waktuMulai->isPast()) {
                $waktuSelesai = Carbon::parse($schedule->tanggal . ' ' . substr($schedule->jam_selesai, 0, 5));
                if ($waktuSelesai->isPast()) {
                    $schedule->update(['status' => 'selesai']);
                }
                return 'Maaf, waktu slot jadwal bimbingan tersebut sudah terlewat.';
            }

            $totalDisetujui = BimbinganBooking::where('schedule_id', $schedule->id)
                ->where('status', 'disetujui')
                ->count();

            if ($totalDisetujui >= ($schedule->kuota ?? 1)) {
                return 'Maaf, kuota slot jadwal ini sudah penuh.';
            }

            BimbinganBooking::create([
                'schedule_id'   => $schedule->id,
                'siswa_id'      => $siswa->id,
                'status'        => 'menunggu',
                'catatan_siswa' => $request->catatan_siswa,
            ]);

            return null;
        });

        if ($errorMessage) {
            return back()->with('error', $errorMessage);
        }

        return redirect()->route('siswa.booking.index')->with('success', 'Permintaan booking bimbingan berhasil dikirim. Menunggu konfirmasi Guru.');
    }

    public function cancel(string $id)
    {
        $siswa = Auth::user();

        DB::transaction(function () use ($id, $siswa) {
            $booking = BimbinganBooking::where('siswa_id', $siswa->id)
                ->where('status', 'menunggu')
                ->lockForUpdate()
                ->findOrFail($id);

            $booking->update(['status' => 'dibatalkan']);

            $schedule = BimbinganSchedule::where('id', $booking->schedule_id)
                ->lockForUpdate()
                ->first();

            if ($schedule) {
                $waktuSelesai = Carbon::parse($schedule->tanggal . ' ' . substr($schedule->jam_selesai, 0, 5));
                $totalDisetujui = BimbinganBooking::where('schedule_id', $schedule->id)
                    ->where('status', 'disetujui')
                    ->count();

                if ($waktuSelesai->isPast()) {
                    $schedule->update(['status' => 'selesai']);
                } elseif ($totalDisetujui < ($schedule->kuota ?? 1)) {
                    $schedule->update(['status' => 'tersedia']);
                }
            }
        });

        return redirect()->route('siswa.booking.index')->with('success', 'Pengajuan booking bimbingan berhasil dibatalkan.');
    }
}
