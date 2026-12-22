<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SibtaDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Ambil ID user dari hasil UserSeeder
        $admin = DB::table('users')->where('email', 'admin@sibta.sch.id')->first();
        $guru1 = DB::table('users')->where('email', 'budi@sibta.sch.id')->first();
        $guru2 = DB::table('users')->where('email', 'siti@sibta.sch.id')->first();

        $cikal = DB::table('users')->where('email', 'cikal@siswa.sibta.sch.id')->first();
        $dinda = DB::table('users')->where('email', 'dinda@siswa.sibta.sch.id')->first();
        $fajar = DB::table('users')->where('email', 'fajar@siswa.sibta.sch.id')->first();
        $nadia = DB::table('users')->where('email', 'nadia@siswa.sibta.sch.id')->first();

        if (!$admin || !$guru1 || !$cikal) {
            $this->command->warn('Jalankan UserSeeder terlebih dahulu!');
            return;
        }

        // 1. JUDUL TA 
        DB::table('judul_tas')->insert([
            [
                'siswa_id'           => $cikal->id,
                'guru_id'            => $guru1->id,
                'judul'              => 'Sistem Informasi Bimbingan Tugas Akhir Berbasis Web (SIBTA)',
                'deskripsi'          => 'Aplikasi untuk memudahkan penjadwalan bimbingan dan tracking revisi siswa PPLG.',
                'status'             => 'disetujui',
                'catatan_pembimbing' => 'Judul sudah bagus dan sesuai ruang lingkup PPLG, silakan lanjut ke Bab I.',
                'created_at'         => $now->copy()->subDays(14),
                'updated_at'         => $now->copy()->subDays(12),
            ],
            [
                'siswa_id'           => $dinda->id,
                'guru_id'            => $guru1->id,
                'judul'              => 'Aplikasi Inventaris Laboratorium Komputer Berbasis Web',
                'deskripsi'          => 'Sistem pendataan peminjaman alat lab dan pelaporan kerusakan.',
                'status'             => 'disetujui',
                'catatan_pembimbing' => 'Disetujui, fokuskan pada fitur QR Code dan laporan PDF.',
                'created_at'         => $now->copy()->subDays(20),
                'updated_at'         => $now->copy()->subDays(18),
            ],
            [
                'siswa_id'           => $fajar->id,
                'guru_id'            => $guru1->id,
                'judul'              => 'Game Edukasi Matematika Untuk Siswa SD',
                'deskripsi'          => 'Game 2D interaktif latihan berhitung dasar.',
                'status'             => 'perlu_revisi',
                'catatan_pembimbing' => 'Perjelas target kelas SD dan metode pengembangan game yang digunakan.',
                'created_at'         => $now->copy()->subDays(5),
                'updated_at'         => $now->copy()->subDays(3),
            ],
            [
                'siswa_id'           => $nadia->id,
                'guru_id'            => $guru2->id,
                'judul'              => 'Website Katalog Produk UMKM Lokal Bandung',
                'deskripsi'          => 'Portal promosi produk makanan dan kerajinan lokal.',
                'status'             => 'menunggu',
                'catatan_pembimbing' => null,
                'created_at'         => $now->copy()->subDays(1),
                'updated_at'         => $now->copy()->subDays(1),
            ],
        ]);

        // 2. JADWAL BIMBINGAN 
        $sched1 = DB::table('bimbingan_schedules')->insertGetId([
            'guru_id'     => $guru1->id,
            'tanggal'     => $now->copy()->addDays(2)->toDateString(),
            'jam_mulai'   => '09:00:00',
            'jam_selesai' => '11:00:00',
            'kuota'       => 3,
            'status'      => 'tersedia',
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        $sched2 = DB::table('bimbingan_schedules')->insertGetId([
            'guru_id'     => $guru1->id,
            'tanggal'     => $now->copy()->addDays(4)->toDateString(),
            'jam_mulai'   => '13:00:00',
            'jam_selesai' => '15:00:00',
            'kuota'       => 2,
            'status'      => 'tersedia',
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        $sched3 = DB::table('bimbingan_schedules')->insertGetId([
            'guru_id'     => $guru2->id,
            'tanggal'     => $now->copy()->addDays(3)->toDateString(),
            'jam_mulai'   => '10:00:00',
            'jam_selesai' => '12:00:00',
            'kuota'       => 3,
            'status'      => 'tersedia',
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        // 3. BOOKING BIMBINGAN 
        DB::table('bimbingan_bookings')->insert([
            [
                'schedule_id'    => $sched1,
                'siswa_id'       => $cikal->id,
                'status'         => 'disetujui',
                'catatan_guru'   => 'Silakan bawa draf Bab II dan UML terbaru.',
                'hidden_by_guru' => 0,
                'catatan_siswa'  => 'Ingin konsultasi revisi ERD dan Use Case.',
                'created_at'     => $now->copy()->subDays(1),
                'updated_at'     => $now,
            ],
            [
                'schedule_id'    => $sched2,
                'siswa_id'       => $fajar->id,
                'status'         => 'menunggu',
                'catatan_guru'   => null,
                'hidden_by_guru' => 0,
                'catatan_siswa'  => 'Pengajuan perbaikan judul TA.',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'schedule_id'    => $sched3,
                'siswa_id'       => $nadia->id,
                'status'         => 'selesai',
                'catatan_guru'   => 'Konsultasi awal selesai, lanjutkan proposal.',
                'hidden_by_guru' => 0,
                'catatan_siswa'  => 'Diskusi ide topik katalog UMKM.',
                'created_at'     => $now->copy()->subDays(3),
                'updated_at'     => $now->copy()->subDays(2),
            ],
        ]);

        // 4. LOG / RIWAYAT BIMBINGAN 
        DB::table('bimbingan_logs')->insert([
            [
                'siswa_id'                => $cikal->id,
                'guru_id'                 => $guru1->id,
                'tanggal_bimbingan'       => $now->copy()->subDays(7)->toDateString(),
                'bab_bimbingan'           => 'Bab I - Pendahuluan',
                'catatan_revisi'          => 'Latar belakang sudah baik, tambahkan batasan masalah agar lebih fokus.',
                'status_kemajuan'         => 'Perlu Revisi',
                'is_diperbaiki_siswa'     => 1,
                'catatan_perbaikan_siswa' => 'Sudah ditambahkan 3 poin batasan masalah sesuai arahan.',
                'waktu_perbaikan_siswa'   => $now->copy()->subDays(5),
                'created_at'              => $now->copy()->subDays(7),
                'updated_at'              => $now->copy()->subDays(5),
            ],
            [
                'siswa_id'                => $cikal->id,
                'guru_id'                 => $guru1->id,
                'tanggal_bimbingan'       => $now->copy()->subDays(3)->toDateString(),
                'bab_bimbingan'           => 'Bab I - Pendahuluan',
                'catatan_revisi'          => 'Revisi sesuai, Bab I disetujui. Lanjut ke perancangan ERD dan Activity Diagram.',
                'status_kemajuan'         => 'ACC Bab',
                'is_diperbaiki_siswa'     => 0,
                'catatan_perbaikan_siswa' => null,
                'waktu_perbaikan_siswa'   => null,
                'created_at'              => $now->copy()->subDays(3),
                'updated_at'              => $now->copy()->subDays(3),
            ],
            [
                'siswa_id'                => $dinda->id,
                'guru_id'                 => $guru1->id,
                'tanggal_bimbingan'       => $now->copy()->subDays(2)->toDateString(),
                'bab_bimbingan'           => 'Bab I - IV Lengkap',
                'catatan_revisi'          => 'Seluruh bab dan demo aplikasi sudah lengkap. Siap mengikuti sidang TA.',
                'status_kemajuan'         => 'Selesai TA',
                'is_diperbaiki_siswa'     => 0,
                'catatan_perbaikan_siswa' => null,
                'waktu_perbaikan_siswa'   => null,
                'created_at'              => $now->copy()->subDays(2),
                'updated_at'              => $now->copy()->subDays(2),
            ],
        ]);

        // 5. PENGUMUMAN 
        DB::table('pengumumen')->insert([
            [
                'user_id'     => $admin->id,
                'judul'       => 'Jadwal Pengumpulan Proposal Tugas Akhir',
                'isi'         => 'Seluruh siswa kelas XII PPLG wajib menyelesaikan pengajuan judul dan proposal TA paling lambat akhir bulan ini.',
                'file_path'   => null,
                'file_name'   => null,
                'target_role' => 'siswa',
                'prioritas'   => 'penting',
                'is_active'   => 1,
                'created_at'  => $now->copy()->subDays(5),
                'updated_at'  => $now->copy()->subDays(5),
            ],
            [
                'user_id'     => $admin->id,
                'judul'       => 'Pemberitahuan Pelaksanaan Sidang TA',
                'isi'         => 'Guru pembimbing diharapkan memperbarui status Siap Sidang bagi siswa yang telah menyelesaikan seluruh revisi.',
                'file_path'   => null,
                'file_name'   => null,
                'target_role' => 'semua',
                'prioritas'   => 'mendesak',
                'is_active'   => 1,
                'created_at'  => $now->copy()->subDays(1),
                'updated_at'  => $now->copy()->subDays(1),
            ],
        ]);
    }
}
