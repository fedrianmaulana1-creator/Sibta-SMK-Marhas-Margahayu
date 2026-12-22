<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\BimbinganBooking;
use App\Models\BimbinganSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GuruBookingController extends Controller
{
    public function index(Request $request)
    {
        $guruId = Auth::id();
        $status = $request->input('status');
        $bookingList = BimbinganBooking::whereHas('schedule', function ($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->where('hidden_by_guru', false)
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->with(['siswa', 'schedule'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('guru.booking.index', compact('bookingList'));
    }

    public function updateStatus(Request $request, string $id)
    {
        $request->validate([
            'status'       => 'required|in:disetujui,ditolak,selesai',
            'catatan_guru' => 'nullable|string|max:1000',
        ]);

        $guruId = Auth::id();
        $statusBaru = $request->status;

        $errorMessage = DB::transaction(function () use ($request, $id, $guruId, $statusBaru) {
            $booking = BimbinganBooking::whereHas('schedule', function ($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })->lockForUpdate()->findOrFail($id);

            $schedule = BimbinganSchedule::where('id', $booking->schedule_id)
                ->lockForUpdate()
                ->firstOrFail();

            $statusLama = $booking->status;

            $transisiValid = match ($statusLama) {
                'menunggu'  => in_array($statusBaru, ['disetujui', 'ditolak'], true),
                'disetujui' => $statusBaru === 'selesai',
                default     => false, 
            };

            if (! $transisiValid) {
                return "Perubahan status dari '{$statusLama}' menjadi '{$statusBaru}' tidak diizinkan.";
            }

            if ($statusBaru === 'disetujui') {
                $sudahDisetujui = BimbinganBooking::where('schedule_id', $schedule->id)
                    ->where('status', 'disetujui')
                    ->count();

                $kuotaMaks = $schedule->kuota ?? 1;
                if ($sudahDisetujui >= $kuotaMaks) {
                    return "Gagal menyetujui! Kuota slot jadwal ini sudah penuh ({$sudahDisetujui}/{$kuotaMaks} siswa).";
                }
            }

            $booking->update([
                'status'       => $statusBaru,
                'catatan_guru' => $request->filled('catatan_guru') ? $request->catatan_guru : $booking->catatan_guru,
            ]);

            $totalDisetujui = BimbinganBooking::where('schedule_id', $schedule->id)
                ->where('status', 'disetujui')
                ->count();

            $totalSelesai = BimbinganBooking::where('schedule_id', $schedule->id)
                ->where('status', 'selesai')
                ->count();

            if ($statusBaru === 'selesai' && $totalDisetujui === 0) {
                $schedule->update(['status' => 'selesai']);
            } elseif (($totalDisetujui + $totalSelesai) >= ($schedule->kuota ?? 1)) {
                $schedule->update(['status' => 'dipesan']);
            } else {
                $schedule->update(['status' => 'tersedia']);
            }

            return null;
        });

        if ($errorMessage) {
            return back()->with('error', $errorMessage);
        }

        return redirect()->route('guru.booking.index')->with('success', 'Status booking bimbingan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $guruId = Auth::id();

        $booking = BimbinganBooking::whereHas('schedule', function ($query) use ($guruId) {
            $query->where('guru_id', $guruId);
        })->findOrFail($id);

        if (!in_array($booking->status, ['ditolak', 'dibatalkan'])) {
            return back()->with('error', 'Booking yang disetujui, selesai, atau masih menunggu tidak dapat dihapus.');
        }

        $booking->update(['hidden_by_guru' => true]);

        return redirect()->route('guru.booking.index')->with('success', 'Data booking berhasil dihapus dari daftar Anda (riwayat penolakan tetap tersimpan di siswa).');
    }
}
