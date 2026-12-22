<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbinganSchedule;
use App\Models\User;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $guruId  = $request->input('guru_id');
        $jurusan = $request->input('jurusan');
        $tanggal = $request->input('tanggal');
        $status  = $request->input('status');
        $gurus = User::where('role', 'guru')
            ->orderBy('name')
            ->get();

        $schedules = BimbinganSchedule::with(['guru', 'booking.siswa'])
            ->when($guruId, function ($query, $guruId) {
                return $query->where('guru_id', $guruId);
            })
            ->when($jurusan, function ($query, $jurusan) {
                return $query->where(function ($q) use ($jurusan) {
                    $q->whereHas('guru', function ($qg) use ($jurusan) {
                        $qg->where('jurusan', $jurusan);
                    })->orWhereHas('booking.siswa', function ($qs) use ($jurusan) {
                        $qs->where('jurusan', $jurusan);
                    });
                });
            })
            ->when($tanggal, function ($query, $tanggal) {
                return $query->where('tanggal', $tanggal);
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'asc')
            ->paginate(10)
            ->withQueryString();

        $conflicts = [];
        $allSchedules = BimbinganSchedule::select('id', 'guru_id', 'tanggal', 'jam_mulai', 'jam_selesai')->get();

        foreach ($allSchedules as $item) {
            $hasOverlap = $allSchedules->contains(function ($other) use ($item) {
                return $other->id !== $item->id
                    && $other->guru_id === $item->guru_id
                    && $other->tanggal === $item->tanggal
                    && $item->jam_mulai < $other->jam_selesai
                    && $item->jam_selesai > $other->jam_mulai;
            });

            if ($hasOverlap) {
                $conflicts[] = $item->id;
            }
        }

        return view('admin.jadwal.index', compact('schedules', 'gurus', 'conflicts', 'guruId', 'jurusan', 'tanggal', 'status'));
    }

    public function destroy(string $id)
    {
        $schedule = BimbinganSchedule::findOrFail($id);
        $schedule->bookings()->delete();
        $schedule->delete();

        return redirect()->route('admin.jadwal.index')->with('success', 'Slot jadwal bimbingan beserta seluruh booking terkait berhasil dihapus oleh Administrator.');
    }
}
