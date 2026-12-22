<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\BimbinganLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SiswaRevisiController extends Controller
{
    public function index(Request $request)
    {
        $siswa = Auth::user();
        $bab = $request->input('bab');

        $revisiList = BimbinganLog::where('siswa_id', $siswa->id)
            ->when($bab, function ($query, $bab) {
                return $query->where('bab_bimbingan', $bab);
            })
            ->with('guru')
            ->latest('tanggal_bimbingan')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.revisi.index', compact('siswa', 'revisiList'));
    }

    public function konfirmasiPerbaikan(Request $request, string $id)
    {
        $request->validate([
            'catatan_perbaikan_siswa' => 'nullable|string|max:500',
        ]);

        $log = BimbinganLog::where('siswa_id', Auth::id())->findOrFail($id);

        if ($log->status_kemajuan !== 'Perlu Revisi') {
            return back()->with('error', 'Catatan ini tidak sedang dalam status perlu revisi.');
        }

        $log->update([
            'is_diperbaiki_siswa'     => true,
            'catatan_perbaikan_siswa' => $request->catatan_perbaikan_siswa,
            'waktu_perbaikan_siswa'   => now(),
        ]);

        return back()->with('success', 'Konfirmasi perbaikan revisi berhasil dikirim ke Guru Pembimbing.');
    }

    public function cetakPdf()
    {
        $siswa = Auth::user();

        $revisiList = BimbinganLog::where('siswa_id', $siswa->id)
            ->with('guru')
            ->orderBy('tanggal_bimbingan', 'asc')
            ->get();

        $judulTa = null;
        foreach (['judul_tas', 'judul_ta', 'pengajuan_juduls'] as $table) {
            if (Schema::hasTable($table)) {
                $judulTa = DB::table($table)
                    ->where('siswa_id', $siswa->id)
                    ->orderByDesc('id')
                    ->first();
                break;
            }
        }

        $guruPembimbing = $revisiList->last()?->guru;
        if (!$guruPembimbing && !empty($siswa->guru_pembimbing_id)) {
            $guruPembimbing = DB::table('users')->where('id', $siswa->guru_pembimbing_id)->first();
        }

        return view('siswa.revisi.cetak', compact('siswa', 'revisiList', 'judulTa', 'guruPembimbing'));
    }
}
