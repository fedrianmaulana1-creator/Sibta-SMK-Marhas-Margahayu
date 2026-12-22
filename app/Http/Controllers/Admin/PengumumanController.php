<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengumumanController extends Controller
{
    public function store(Request $request)
    {
        if (isset($_FILES['lampiran']) && $_FILES['lampiran']['error'] !== UPLOAD_ERR_OK && $_FILES['lampiran']['error'] !== UPLOAD_ERR_NO_FILE) {
            return back()->withErrors([
                'lampiran' => 'Server PHP menolak file (Kode Error: ' . $_FILES['lampiran']['error'] . '). Ukuran PDF kemungkinan melebihi batas upload_max_filesize di php.ini (' . ini_get('upload_max_filesize') . ').',
            ])->withInput();
        }

        $request->validate([
            'judul'       => 'required|string|max:255',
            'isi'         => 'required|string',
            'target_role' => 'required|in:semua,guru,siswa',
            'prioritas'   => 'required|in:info,penting,mendesak',
            'lampiran'    => 'nullable|file|mimes:pdf|max:10240', 
        ]);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('lampiran')) {
            $file     = $request->file('lampiran');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('pengumuman-pdf', 'public');
        }

        Pengumuman::create([
            'user_id'     => Auth::id(),
            'judul'       => $request->judul,
            'isi'         => $request->isi,
            'file_path'   => $filePath,
            'file_name'   => $fileName,
            'target_role' => $request->target_role,
            'prioritas'   => $request->prioritas,
            'is_active'   => true,
        ]);

        return back()->with('success', $fileName ? "Pengumuman & lampiran ($fileName) berhasil dipublikasikan." : 'Pengumuman berhasil dipublikasikan.');
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        if (isset($_FILES['lampiran']) && $_FILES['lampiran']['error'] !== UPLOAD_ERR_OK && $_FILES['lampiran']['error'] !== UPLOAD_ERR_NO_FILE) {
            return back()->withErrors([
                'lampiran' => 'Server PHP menolak file (Kode Error: ' . $_FILES['lampiran']['error'] . '). Batas upload PHP saat ini: ' . ini_get('upload_max_filesize'),
            ])->withInput();
        }

        $request->validate([
            'judul'       => 'required|string|max:255',
            'isi'         => 'required|string',
            'target_role' => 'required|in:semua,guru,siswa',
            'prioritas'   => 'required|in:info,penting,mendesak',
            'is_active'   => 'nullable|boolean',
            'lampiran'    => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = [
            'judul'       => $request->judul,
            'isi'         => $request->isi,
            'target_role' => $request->target_role,
            'prioritas'   => $request->prioritas,
            'is_active'   => $request->boolean('is_active'),
        ];

        if ($request->hasFile('lampiran')) {
            if ($pengumuman->file_path && Storage::disk('public')->exists($pengumuman->file_path)) {
                Storage::disk('public')->delete($pengumuman->file_path);
            }
            $file              = $request->file('lampiran');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_path'] = $file->store('pengumuman-pdf', 'public');
        }

        if ($request->boolean('hapus_lampiran') && $pengumuman->file_path) {
            if (Storage::disk('public')->exists($pengumuman->file_path)) {
                Storage::disk('public')->delete($pengumuman->file_path);
            }
            $data['file_path'] = null;
            $data['file_name'] = null;
        }

        $pengumuman->update($data);

        return back()->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        if ($pengumuman->file_path && Storage::disk('public')->exists($pengumuman->file_path)) {
            Storage::disk('public')->delete($pengumuman->file_path);
        }

        $pengumuman->delete();
        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}