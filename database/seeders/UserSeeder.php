<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@sibta.sch.id'],
            [
                'name'          => 'Admin SIBTA',
                'nis_nip'       => '198001012005011001',
                'password'      => Hash::make('password123'),
                'role'          => 'admin',
                'jenis_kelamin' => 'Laki-laki',
            ]
        );

        // 2. Akun Guru Pembimbing (2 Akun)
        $guru1 = User::updateOrCreate(
            ['email' => 'budi@sibta.sch.id'],
            [
                'name'            => 'Pak Budi, S.Kom',
                'nis_nip'         => '198502022010011002',
                'password'        => Hash::make('password123'),
                'role'            => 'guru',
                'kuota_bimbingan' => 10,
                'jenis_kelamin'   => 'Laki-laki',
            ]
        );

        $guru2 = User::updateOrCreate(
            ['email' => 'siti@sibta.sch.id'],
            [
                'name'            => 'Bu Siti Rahmawati, S.Kom',
                'nis_nip'         => '198704152012012003',
                'password'        => Hash::make('password123'),
                'role'            => 'guru',
                'kuota_bimbingan' => 10,
                'jenis_kelamin'   => 'Perempuan',
            ]
        );

        // 3. Akun Siswa (5 Akun - Jurusan PPLG)
        $siswaList = [
            [
                'email'              => 'cikal@siswa.sibta.sch.id',
                'name'               => 'Cikal Pratama',
                'nis_nip'            => '212210001',
                'jurusan'            => 'Pengembangan Perangkat Lunak dan Gim (PPLG)',
                'kelas'              => 'XII PPLG 1',
                'jenis_kelamin'      => 'Laki-laki',
                'guru_pembimbing_id' => $guru1->id,
                'is_siap_sidang'     => false,
            ],
            [
                'email'              => 'dinda@siswa.sibta.sch.id',
                'name'               => 'Dinda Aulia',
                'nis_nip'            => '212210002',
                'jurusan'            => 'Pengembangan Perangkat Lunak dan Gim (PPLG)',
                'kelas'              => 'XII PPLG 1',
                'jenis_kelamin'      => 'Perempuan',
                'guru_pembimbing_id' => $guru1->id,
                'is_siap_sidang'     => true, 
            ],
            [
                'email'              => 'fajar@siswa.sibta.sch.id',
                'name'               => 'Fajar Nugroho',
                'nis_nip'            => '212210003',
                'jurusan'            => 'Pengembangan Perangkat Lunak dan Gim (PPLG)',
                'kelas'              => 'XII PPLG 2',
                'jenis_kelamin'      => 'Laki-laki',
                'guru_pembimbing_id' => $guru1->id,
                'is_siap_sidang'     => false,
            ],
            [
                'email'              => 'nadia@siswa.sibta.sch.id',
                'name'               => 'Nadia Putri',
                'nis_nip'            => '212210004',
                'jurusan'            => 'Pengembangan Perangkat Lunak dan Gim (PPLG)',
                'kelas'              => 'XII PPLG 2',
                'jenis_kelamin'      => 'Perempuan',
                'guru_pembimbing_id' => $guru2->id,
                'is_siap_sidang'     => false,
            ],
            [
                'email'              => 'rizky@siswa.sibta.sch.id',
                'name'               => 'Rizky Ramadhan',
                'nis_nip'            => '212210005',
                'jurusan'            => 'Pengembangan Perangkat Lunak dan Gim (PPLG)',
                'kelas'              => 'XII PPLG 1',
                'jenis_kelamin'      => 'Laki-laki',
                'guru_pembimbing_id' => $guru2->id,
                'is_siap_sidang'     => false,
            ],
        ];

        foreach ($siswaList as $siswa) {
            User::updateOrCreate(
                ['email' => $siswa['email']],
                array_merge($siswa, [
                    'password' => Hash::make('password123'),
                    'role'     => 'siswa',
                ])
            );
        }
    }
}
