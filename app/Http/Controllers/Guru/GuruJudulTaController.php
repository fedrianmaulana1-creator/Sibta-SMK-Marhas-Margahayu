<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\JudulTa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruJudulTaController extends Controller
{
    public function index(Request $request)
    {
        $guruId = Auth::id();
        $status = $request->input('status');
        $search = $request->input('search');

        $judulList = JudulTa::where('guru_id', $guruId)
            ->when($status, function ($query, $status) {
                if (in_array($status, ['revisi', 'perlu_revisi'])) {
                    return $query->whereIn('status', ['revisi', 'perlu_revisi']);
                }
                return $query->where('status', $status);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                      ->orWhereHas('siswa', function ($sq) use ($search) {
                          $sq->where('name', 'like', "%{$search}%")
                            ->orWhere('nis_nip', 'like', "%{$search}%");
                      });
                });
            })
            ->with('siswa')
            ->latest()
            ->paginate(10);

        return view('guru.judul.index', compact('judulList'));
    }

    public function updateStatus(Request $request, string $id)
    {
        $request->validate([
            'status'             => 'required|in:disetujui,perlu_revisi,revisi,ditolak',
            'catatan_pembimbing' => 'required|string|max:1000',
        ]);

        $guruId = Auth::id();
        $judul = JudulTa::where('guru_id', $guruId)->findOrFail($id);

        $statusBaru = $request->status;
        if ($statusBaru === 'perlu_revisi') {
            $statusBaru = 'revisi';
        }

        $judul->update([
            'status'             => $statusBaru,
            'catatan_pembimbing' => $request->catatan_pembimbing,
        ]);

        return redirect()->route('guru.judul.index')->with('success', 'Status pengajuan judul TA berhasil diperbarui.');
    }
}