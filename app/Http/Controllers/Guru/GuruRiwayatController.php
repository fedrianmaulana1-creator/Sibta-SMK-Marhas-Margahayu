<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\BimbinganLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruRiwayatController extends Controller
{
    private array $babWajib = [
        'BAB 1 Pendahuluan',
        'BAB 2 Landasan Teori',
        'BAB 3 Perancangan/Metode',
        'BAB 4 Hasil & Pembahasan',
        'BAB 5 Penutup & Kesimpulan',
    ];

    private string $babAkhir = 'BAB 5 Penutup & Kesimpulan';

    public function index(Request $request)
    {
        $guruId  = Auth::id();
        $siswaId =$request->input('siswa_id');

        $siswaList = User::where('role', 'siswa')
            ->where('guru_pembimbing_id', $guruId)
            ->get();

        $jumlahPerbaikanBaru = BimbinganLog::where('guru_id',$guruId)
            ->where('status_kemajuan', 'Perlu Revisi')
            ->where('is_diperbaiki_siswa', true)
            ->count();

        $riwayatList = BimbinganLog::where('guru_id',$guruId)
            ->when($siswaId, function ($query,$siswaId) {
                return $query->where('siswa_id',$siswaId);
            })
            ->with('siswa')
            ->latest('tanggal_bimbingan')
            ->paginate(10)
            ->withQueryString();

        return view('guru.riwayat.index', compact('riwayatList', 'siswaList', 'jumlahPerbaikanBaru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'          => 'required|exists:users,id',
            'bab_bimbingan'     => 'required|string|max:100',
            'catatan_revisi'    => 'required|string',
            'status_kemajuan'   => 'required|in:ACC Bab,Perlu Revisi',
            'tanggal_bimbingan' => 'required|date',
        ], [
            'status_kemajuan.in' => 'Saat membuat catatan bab baru, status hanya boleh Perlu Revisi atau ACC Bab.',
        ]);

        $guruId = Auth::id();
        $isMentee = User::where('id',$request->siswa_id)
            ->where('guru_pembimbing_id', $guruId)
            ->exists();

        if (!$isMentee) {
            return back()->with('error', 'Siswa tersebut bukan merupakan siswa bimbingan Anda.');
        }

        $sudahAda = BimbinganLog::where('siswa_id',$request->siswa_id)
            ->where('bab_bimbingan', $request->bab_bimbingan)
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->with(
                'error',
                "Catatan revisi untuk {$request->bab_bimbingan} siswa ini sudah tercatat. Silakan edit/verifikasi catatan yang sudah ada."
            );
        }

        BimbinganLog::create([
            'guru_id'           => $guruId,
            'siswa_id'          => $request->siswa_id,
            'bab_bimbingan'     => $request->bab_bimbingan,
            'catatan_revisi'    => $request->catatan_revisi,
            'status_kemajuan'   => $request->status_kemajuan,
            'tanggal_bimbingan' => $request->tanggal_bimbingan,
        ]);

        $this->sinkronSiapSidang((int)$request->siswa_id);

        return redirect()->route('guru.riwayat.index')->with('success', 'Catatan revisi & riwayat bimbingan berhasil disimpan.');
    }

    public function verifikasiPerbaikan(Request $request, string$id)
    {
        $request->validate([
            'status_kemajuan' => 'required|in:ACC Bab,Perlu Revisi,Selesai TA',
            'catatan_revisi'  => 'required|string',
        ]);

        $log = BimbinganLog::where('guru_id', Auth::id())->findOrFail($id);

        if ($request->status_kemajuan === 'Selesai TA') {
            if ($log->bab_bimbingan !==$this->babAkhir) {
                return back()->with(
                    'error',
                    'Keputusan Selesai Seluruh TA (Siap Sidang) hanya tersedia pada BAB 5 Penutup & Kesimpulan.'
                );
            }

            $babSudahAcc = BimbinganLog::where('siswa_id',$log->siswa_id)
                ->whereIn('bab_bimbingan', $this->babWajib)
                ->whereIn('status_kemajuan', ['ACC Bab', 'Selesai TA'])
                ->pluck('bab_bimbingan')
                ->unique()
                ->count();

            $sedangAccBabIni = in_array($log->bab_bimbingan,$this->babWajib)
                && !in_array($log->status_kemajuan, ['ACC Bab', 'Selesai TA']);

            $totalAcc = $babSudahAcc + ($sedangAccBabIni ? 1 : 0);

            if ($totalAcc < count($this->babWajib)) {
                return back()->with(
                    'error',
                    'Belum bisa ditetapkan Selesai TA / Siap Sidang! Pastikan semua bab wajib (BAB 1 sampai BAB 5) sudah tercatat dan di-ACC.'
                );
            }
        }

        $log->update([
            'status_kemajuan'     => $request->status_kemajuan,
            'catatan_revisi'      => $request->catatan_revisi,
            'is_diperbaiki_siswa' => $request->status_kemajuan === 'Perlu Revisi' ? false : $log->is_diperbaiki_siswa,
        ]);

        $this->sinkronSiapSidang((int)$log->siswa_id);

        $pesan = 'Status revisi siswa berhasil diperbarui.';
        if ($request->status_kemajuan === 'Perlu Revisi') {$pesan .= ' Jika siswa sebelumnya berstatus Siap Sidang, status tersebut otomatis dibatalkan.';
        }

        return back()->with('success', $pesan);
    }

    public function destroy(string $id)
    {
        $log = BimbinganLog::where('guru_id', Auth::id())->findOrFail($id);
        $siswaId = (int)$log->siswa_id;
        $log->delete();

        $this->sinkronSiapSidang($siswaId);

        return back()->with('success', 'Catatan riwayat bimbingan berhasil dihapus.');
    }

    /**
     * Sinkronisasi otomatis status Siap Sidang siswa & BAB 5:
     * - Jika ada bab yang Perlu Revisi / belum lengkap, otomatis batalkan is_siap_sidang
     *   dan turunkan status BAB 5 dari 'Selesai TA' kembali menjadi 'ACC Bab'.
     * - Jika semua 5 bab sudah ACC / Selesai TA, set is_siap_sidang = true.
     */
    private function sinkronSiapSidang(int $siswaId): void
    {
        $jumlahAcc = BimbinganLog::where('siswa_id',$siswaId)
            ->whereIn('bab_bimbingan', $this->babWajib)
            ->whereIn('status_kemajuan', ['ACC Bab', 'Selesai TA'])
            ->pluck('bab_bimbingan')
            ->unique()
            ->count();

        $lengkap = $jumlahAcc >= count($this->babWajib);

        if (!$lengkap) {
            BimbinganLog::where('siswa_id', $siswaId)
                ->where('bab_bimbingan', $this->babAkhir)
                ->where('status_kemajuan', 'Selesai TA')
                ->update(['status_kemajuan' => 'ACC Bab']);

            User::where('id', $siswaId)->update([
                'is_siap_sidang' => false,
            ]);
        } else {
            User::where('id', $siswaId)->update([
                'is_siap_sidang' => true,
            ]);
        }
    }
}
