<?php

use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

// Controller Admin
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\GuruManagementController;
use App\Http\Controllers\Admin\SiswaManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\PlottingController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminJudulTaController;
use App\Http\Controllers\Admin\AdminRiwayatController;
use App\Http\Controllers\Admin\AdminLaporanController;
use App\Http\Controllers\Admin\PengumumanController;

// Controller Guru
use App\Http\Controllers\Guru\GuruDashboardController;
use App\Http\Controllers\Guru\GuruSiswaController;
use App\Http\Controllers\Guru\GuruJudulTaController;
use App\Http\Controllers\Guru\GuruJadwalController;
use App\Http\Controllers\Guru\GuruBookingController;
use App\Http\Controllers\Guru\GuruRiwayatController;

// Controller Siswa
use App\Http\Controllers\Siswa\SiswaDashboardController;
use App\Http\Controllers\Siswa\SiswaJudulTaController;
use App\Http\Controllers\Siswa\SiswaBookingController;
use App\Http\Controllers\Siswa\SiswaRevisiController;


Route::get('/', function (Request $request) {
    if (Auth::check()) {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
    return view('auth.portal');
})->name('portal');

Route::get('/admin/login', function (Request $request) {
    if (Auth::check()) {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
    return view('auth.login', ['role' => 'admin']);
})->name('admin.login');

Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
})->middleware('guest')->name('google.login');

Route::get('/auth/google/callback', function (Request $request) {
    try {
        $googleUser = Socialite::driver('google')->user();
        
        $user = User::where('email', $googleUser->getEmail())->first();

        if (! $user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Email Google Anda belum terdaftar di SIBTA. Silakan hubungi Admin Sekolah.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'guru'  => redirect()->route('guru.dashboard'),
            default => redirect()->route('siswa.dashboard'),
        };
    } catch (\Exception $e) {
        return redirect()->route('login')->withErrors([
            'email' => 'Gagal melakukan login via Google, silakan coba lagi.',
        ]);
    }
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// 1. MODUL & DASHBOARD KHUSUS ADMIN
Route::middleware(['auth', 'verified', 'role:admin', 'prevent.back'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        
        // Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // CRUD Pengumuman Penting 
        Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
        Route::put('/pengumuman/{pengumuman}', [PengumumanController::class, 'update'])->name('pengumuman.update');
        Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');

        // Data Master 
        Route::resource('guru', GuruManagementController::class);
        Route::resource('siswa', SiswaManagementController::class);
        Route::resource('users', UserManagementController::class);

        // Plotting Pembimbing
        Route::get('/plotting', [PlottingController::class, 'index'])->name('plotting.index');
        Route::post('/plotting', [PlottingController::class, 'store'])->name('plotting.store');
        Route::delete('/plotting/{id}', [PlottingController::class, 'destroy'])->name('plotting.destroy');

        // Validasi & Data Judul TA
        Route::get('/judul', [AdminJudulTaController::class, 'index'])->name('judul.index');
        Route::put('/judul/{id}', [AdminJudulTaController::class, 'update'])->name('judul.update');
        Route::delete('/judul/{id}', [AdminJudulTaController::class, 'destroy'])->name('judul.destroy');

        // Jadwal Bimbingan (Monitoring + Hapus Darurat)
        Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
        Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

        // Booking Bimbingan (Monitoring + Hapus Darurat)
        Route::get('/booking', [AdminBookingController::class, 'index'])->name('booking.index');
        Route::delete('/booking/{id}', [AdminBookingController::class, 'destroy'])->name('booking.destroy');

        // Riwayat & Catatan Revisi (Monitoring + Hapus Darurat)
        Route::get('/riwayat', [AdminRiwayatController::class, 'index'])->name('riwayat.index');
        Route::delete('/riwayat/{id}', [AdminRiwayatController::class, 'destroy'])->name('riwayat.destroy');

        // Laporan Rekapitulasi (Read-Only)
        Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    });


// 2. MODUL & DASHBOARD KHUSUS GURU PEMBIMBING
Route::middleware(['auth', 'verified', 'role:guru', 'prevent.back'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {
        
        // Dashboard Utama Guru
        Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');

        // Data Siswa Bimbingan & Status Siap Sidang
        Route::get('/siswa', [GuruSiswaController::class, 'index'])->name('siswa.index');
        Route::get('/siswa/{id}', [GuruSiswaController::class, 'show'])->name('siswa.show');
        Route::put('/siswa/{id}/siap-sidang', [GuruSiswaController::class, 'toggleSiapSidang'])->name('siswa.toggleSiapSidang');

        // Pengajuan & Persetujuan Judul TA
        Route::get('/judul', [GuruJudulTaController::class, 'index'])->name('judul.index');
        Route::put('/judul/{id}/status', [GuruJudulTaController::class, 'updateStatus'])->name('judul.updateStatus');

        // Pengelolaan Jadwal Bimbingan
        Route::get('/jadwal', [GuruJadwalController::class, 'index'])->name('jadwal.index');
        Route::post('/jadwal', [GuruJadwalController::class, 'store'])->name('jadwal.store');
        Route::delete('/jadwal/{id}', [GuruJadwalController::class, 'destroy'])->name('jadwal.destroy');

        // Persetujuan Booking Bimbingan
        Route::get('/booking', [GuruBookingController::class, 'index'])->name('booking.index');
        Route::put('/booking/{id}/status', [GuruBookingController::class, 'updateStatus'])->name('booking.updateStatus');
        Route::delete('/booking/{id}', [GuruBookingController::class, 'destroy'])->name('booking.destroy');

        // Catatan Revisi & Riwayat Bimbingan
        Route::get('/riwayat', [GuruRiwayatController::class, 'index'])->name('riwayat.index');
        Route::post('/riwayat', [GuruRiwayatController::class, 'store'])->name('riwayat.store');
        Route::put('/riwayat/{id}/verifikasi', [GuruRiwayatController::class, 'verifikasiPerbaikan'])->name('riwayat.verifikasi');
        Route::delete('/riwayat/{id}', [GuruRiwayatController::class, 'destroy'])->name('riwayat.destroy');
    });

// 3. MODUL & DASHBOARD KHUSUS SISWA TA
Route::middleware(['auth', 'verified', 'role:siswa', 'prevent.back'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        
        // Dashboard Utama Siswa
        Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');

        // Pengajuan & Status Judul TA
        Route::get('/judul', [SiswaJudulTaController::class, 'index'])->name('judul.index');
        Route::post('/judul', [SiswaJudulTaController::class, 'store'])->name('judul.store');

        // Booking, Jadwal & Status Bimbingan
        Route::get('/booking', [SiswaBookingController::class, 'index'])->name('booking.index');
        Route::post('/booking', [SiswaBookingController::class, 'store'])->name('booking.store');
        Route::delete('/booking/{id}/cancel', [SiswaBookingController::class, 'cancel'])->name('booking.cancel');

        // Catatan Revisi & Riwayat Bimbingan
        Route::get('/revisi', [SiswaRevisiController::class, 'index'])->name('revisi.index');
        Route::put('/revisi/{id}/konfirmasi-perbaikan', [SiswaRevisiController::class, 'konfirmasiPerbaikan'])->name('revisi.konfirmasiPerbaikan');
        Route::get('/revisi/cetak-pdf', [SiswaRevisiController::class, 'cetakPdf'])->name('revisi.cetakPdf');
    });

require __DIR__.'/auth.php';