<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbinganBooking;
use App\Models\User;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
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

        $bookings = BimbinganBooking::with(['siswa', 'schedule.guru'])
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($jurusan, function ($query, $jurusan) {
                return $query->whereHas('siswa', function ($q) use ($jurusan) {
                    $q->where('jurusan', $jurusan);
                });
            })
            ->when($guruId, function ($query, $guruId) {
                return $query->whereHas('schedule', function ($q) use ($guruId) {
                    $q->where('guru_id', $guruId);
                });
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('topik', 'like', "%{$search}%")
                      ->orWhereHas('siswa', function ($sq) use ($search) {
                          $sq->where('name', 'like', "%{$search}%")
                            ->orWhere('nis_nip', 'like', "%{$search}%")
                            ->orWhere('kelas', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(10);

        return view('admin.booking.index', compact('bookings', 'gurus', 'status', 'jurusan', 'guruId', 'search'));
    }

    public function destroy(string $id)
    {
        $booking = BimbinganBooking::with('schedule')->findOrFail($id);

        if ($booking->schedule && in_array($booking->schedule->status, ['dipesan', 'dibooking'])) {
            $booking->schedule->update(['status' => 'tersedia']);
        }

        $booking->delete();

        return redirect()->route('admin.booking.index')->with('success', 'Data booking bimbingan berhasil dihapus dan slot jadwal dikembalikan menjadi tersedia.');
    }
}