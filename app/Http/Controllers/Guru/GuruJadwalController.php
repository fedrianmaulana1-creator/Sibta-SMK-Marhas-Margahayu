<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\BimbinganSchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruJadwalController extends Controller
{
    public function index()
    {
        $guruId = Auth::id();

        $jadwalTersedia = BimbinganSchedule::where('guru_id', $guruId)
            ->where('status', 'tersedia')
            ->get();

        foreach ($jadwalTersedia as $item) {
            $waktuSelesai = Carbon::parse($item->tanggal . ' ' . substr($item->jam_selesai, 0, 5));
            if ($waktuSelesai->isPast()) {
                $item->update(['status' => 'selesai']);
            }
        }

        $jadwalList = BimbinganSchedule::where('guru_id', $guruId)
            ->with(['bookings.siswa'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'asc')
            ->paginate(10);

        $jumlahSiswaBimbingan = User::where('role', 'siswa')
            ->where('guru_pembimbing_id', $guruId)
            ->count();

        return view('guru.jadwal.index', compact('jadwalList', 'jumlahSiswaBimbingan'));
    }

    public function store(Request $request)
    {
        $guruId = Auth::id();

        $jumlahSiswaBimbingan = User::where('role', 'siswa')
            ->where('guru_pembimbing_id', $guruId)
            ->count();

        if ($jumlahSiswaBimbingan < 1) {
            return back()->withInput()->with('error', 'Anda belum memiliki siswa bimbingan yang di-plotting oleh Admin.');
        }

        $validated = $request->validate([
            'tanggal'     => 'required|date|after_or_equal:today',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kuota'       => 'required|integer|min:1|max:' . $jumlahSiswaBimbingan,
        ], [
            'tanggal.after_or_equal' => 'Tanggal jadwal tidak boleh di hari yang sudah lewat.',
            'jam_selesai.after'      => 'Jam selesai harus lebih akhir dari jam mulai.',
            'kuota.min'              => 'Kuota minimal 1 siswa.',
            'kuota.max'              => "Kuota tidak boleh melebihi jumlah siswa bimbingan Anda ({$jumlahSiswaBimbingan} siswa).",
        ]);

        $waktuMulai = Carbon::parse($validated['tanggal'] . ' ' . substr($validated['jam_mulai'], 0, 5));
        if ($waktuMulai->isPast()) {
            return back()->withInput()->with('error', 'Gagal simpan: jam mulai tersebut sudah terlewat.');
        }

        $bentrok = BimbinganSchedule::where('guru_id', $guruId)
            ->where('tanggal', $validated['tanggal'])
            ->whereRaw('substr(jam_mulai, 1, 5) < ? AND substr(jam_selesai, 1, 5) > ?', [
                substr($validated['jam_selesai'], 0, 5),
                substr($validated['jam_mulai'], 0, 5),
            ])
            ->exists();

        if ($bentrok) {
            return back()->withInput()->with('error', 'Gagal simpan: jam tersebut bentrok dengan jadwal yang sudah ada.');
        }

        BimbinganSchedule::create([
            'guru_id'     => $guruId,
            'tanggal'     => $validated['tanggal'],
            'jam_mulai'   => substr($validated['jam_mulai'], 0, 5),
            'jam_selesai' => substr($validated['jam_selesai'], 0, 5),
            'kuota'       => (int) $validated['kuota'],
            'status'      => 'tersedia',
        ]);

        return redirect()->route('guru.jadwal.index')->with('success', 'Slot jadwal berhasil ditambahkan (Kuota: ' . $validated['kuota'] . ' siswa).');
    }

    public function destroy(string $id)
    {
        $jadwal = BimbinganSchedule::where('guru_id', Auth::id())->findOrFail($id);

        $adaBookingAktif = $jadwal->bookings()
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->exists();

        if ($jadwal->status === 'dipesan' || $adaBookingAktif) {
            return back()->with('error', 'Jadwal tidak dapat dihapus karena sudah dipesan atau masih memiliki pengajuan booking yang menunggu konfirmasi.');
        }

        $jadwal->delete();

        return redirect()->route('guru.jadwal.index')->with('success', 'Slot jadwal berhasil dihapus.');
    }
}
