<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\JudulTa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaJudulTaController extends Controller
{
    public function index()
    {
        $siswa = Auth::user();
        $judulTa = JudulTa::where('siswa_id', $siswa->id)->latest()->first();
        $guruPembimbing = $siswa->pembimbing;

        return view('siswa.judul.index', compact('siswa', 'judulTa', 'guruPembimbing'));
    }

    public function store(Request $request)
    {
        $siswa = Auth::user();

        if (!$siswa->guru_pembimbing_id) {
            return back()->with('error', 'Anda belum di-plotting Guru Pembimbing oleh Admin.');
        }

        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string|min:10',
        ]);

        $judulExisting = JudulTa::where('siswa_id', $siswa->id)->latest()->first();

        if ($judulExisting && $judulExisting->status === 'disetujui') {
            return back()->with('error', 'Judul TA Anda sudah disetujui.');
        }

        if ($judulExisting && $judulExisting->status === 'menunggu') {
            return back()->with('error', 'Pengajuan judul Anda masih dalam peninjauan.');
        }

        if ($judulExisting) {
            $judulExisting->update([
                'judul'              => $request->judul,
                'deskripsi'          => $request->deskripsi,
                'status'             => 'menunggu', 
                'catatan_pembimbing' => null,
            ]);

            return redirect()->route('siswa.judul.index')->with('success', 'Perbaikan usulan judul TA berhasil dikirim ulang ke Guru Pembimbing.');
        }

        JudulTa::create([
            'siswa_id'  => $siswa->id,
            'guru_id'   => $siswa->guru_pembimbing_id,
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status'    => 'menunggu',
        ]);

        return redirect()->route('siswa.judul.index')->with('success', 'Pengajuan judul TA berhasil dikirim!');
    }
}