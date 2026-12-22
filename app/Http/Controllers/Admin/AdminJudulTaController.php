<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JudulTa;
use App\Models\User;
use Illuminate\Http\Request;

class AdminJudulTaController extends Controller
{
    public function index(Request $request)
    {
        $status  = $request->input('status');
        $jurusan = $request->input('jurusan');
        $guruId  = $request->input('guru_id');
        $search  = $request->input('search');

        $gurus = User::where('role', 'guru')
            ->orderBy('name')
            ->get();

        $judulTas = JudulTa::with(['siswa', 'guru'])
            ->when($status, function ($query, $status) {
                if (in_array($status, ['revisi', 'perlu_revisi'])) {
                    return $query->whereIn('status', ['revisi', 'perlu_revisi']);
                }
                return $query->where('status', $status);
            })
            ->when($jurusan, function ($query, $jurusan) {
                return $query->whereHas('siswa', function ($sq) use ($jurusan) {
                    $sq->where('jurusan', $jurusan);
                });
            })
            ->when($guruId, function ($query, $guruId) {
                return $query->where('guru_id', $guruId);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                      ->orWhereHas('siswa', function ($sq) use ($search) {
                          $sq->where('name', 'like', "%{$search}%")
                            ->orWhere('nis_nip', 'like', "%{$search}%")
                            ->orWhere('kelas', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.judul.index', compact('judulTas', 'gurus', 'status', 'jurusan', 'guruId', 'search'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul'              => 'required|string|max:255',
            'deskripsi'          => 'required|string',
            'status'             => 'required|in:menunggu,disetujui,revisi,perlu_revisi,ditolak',
            'catatan_pembimbing' => 'nullable|string|max:1000',
        ], [
            'status.in' => 'Status Siap Sidang tidak dapat ditetapkan dari menu Judul TA. Penetapan dilakukan melalui verifikasi BAB 1–5 oleh Guru Pembimbing.',
        ]);

        $judulTa = JudulTa::findOrFail($id);

        $statusBaru = $request->status;
        if ($statusBaru === 'perlu_revisi') {
            $statusBaru = 'revisi';
        }

        $judulTa->update([
            'judul'              => $request->judul,
            'deskripsi'          => $request->deskripsi,
            'status'             => $statusBaru,
            'catatan_pembimbing' => $request->catatan_pembimbing,
        ]);

        return redirect()->route('admin.judul.index')->with('success', 'Data Judul TA berhasil diperbarui oleh Administrator.');
    }

    public function destroy(string $id)
    {
        $judulTa = JudulTa::findOrFail($id);
        $judulTa->delete();

        return redirect()->route('admin.judul.index')->with('success', 'Data Judul TA berhasil dihapus dari sistem.');
    }
}
