# SIBTA — Sistem Informasi Bimbingan Tugas Akhir

**SIBTA** adalah aplikasi web yang dikembangkan untuk mendigitalisasi dan mengelola proses bimbingan Tugas Akhir (TA) siswa di **SMK Marhas Margahayu**, khususnya pada kompetensi keahlian **Teknik Mesin & Otomotif (TMO)** dan **Pengembangan Perangkat Lunak dan Gim (PPLG)**.

Aplikasi ini menggantikan proses pencatatan manual agar *plotting* pembimbing, pengajuan dan validasi judul, penjadwalan konsultasi berkuota, pencatatan riwayat revisi, hingga pencetakan **Kartu Kendali Bimbingan** dapat berjalan lebih terstruktur, transparan, dan mudah dipantau.

---

## Latar Belakang & Tujuan

Sebelumnya, proses bimbingan Tugas Akhir di lingkungan sekolah dilakukan secara manual sehingga kerap menimbulkan kendala dalam hal:
- Penjadwalan konsultasi yang bertabrakan atau tidak terkontrol kuotanya.
- Pencatatan riwayat revisi dan progres bimbingan yang tersebar.
- Kesulitan pemantauan status siswa yang sudah siap sidang secara terpusat.

**Tujuan pengembangan SIBTA:**
1. Menyediakan platform terpusat bagi Administrator, Guru Pembimbing, dan Siswa.
2. Menerapkan mekanisme pemesanan (*booking*) jadwal bimbingan berbasis kuota dengan penguncian transaksi (`lockForUpdate()`) untuk mencegah *overbooking*.
3. Mempermudah pencetakan dokumen administrasi berupa Kartu Kendali Bimbingan siap cetak / simpan sebagai PDF melalui peramban.

---

## Alur Kerja Sistem

1. **Administrator** menambahkan/mengelola akun pengguna dan melakukan *plotting* Guru Pembimbing ke masing-masing siswa sesuai kompetensi keahlian dan kapasitas kuota.
2. **Siswa** masuk ke sistem (menggunakan akun lokal atau Google OAuth), lalu mengajukan judul Tugas Akhir.
3. **Guru Pembimbing** memeriksa dan memvalidasi judul TA (status: *Menunggu*, *Perlu Revisi*, *Disetujui*, atau *Ditolak*).
4. **Guru Pembimbing** membuka slot jadwal bimbingan dengan kuota tertentu.
5. **Siswa** memesan (*booking*) slot jadwal yang tersedia (maksimal satu *booking* aktif dalam satu waktu).
6. **Guru Pembimbing** menyetujui atau menolak *booking*, mencatat log revisi/hasil konsultasi, dan menetapkan status **Siap Sidang** jika seluruh bimbingan telah selesai.
7. **Siswa** dapat mencetak **Kartu Kendali Bimbingan** (tersedia opsi simpan sebagai PDF via browser) yang merangkum seluruh riwayat bimbingan.

---

## Fitur Utama

### 1. Administrator
- **Dasbor Statistik *Real-Time*:** Ringkasan total siswa, guru pembimbing, jumlah siswa berstatus Siap Sidang, serta sebaran *plotting* per jurusan.
- **Manajemen Pengguna (CRUD):** Pengelolaan akun Administrator, Guru Pembimbing, dan Siswa lengkap dengan fitur pencarian dan filter.
- ***Plotting* Guru Pembimbing:** Pembagian siswa ke guru pembimbing berdasarkan kompetensi keahlian (TMO/PPLG) dan batas kuota pembimbing.
- **Manajemen Pengumuman:** Publikasi pengumuman sekolah beserta fitur unggah dan unduh lampiran dokumen PDF.

### 2. Guru Pembimbing
- **Daftar Siswa Bimbingan:** Pemantauan progres judul dan riwayat konsultasi seluruh siswa yang dibimbing.
- **Validasi Judul TA:** Persetujuan, penolakan, atau permintaan revisi judul disertai catatan.
- **Manajemen Slot Jadwal:** Pembukaan dan pengaturan jadwal bimbingan berkuota.
- **Persetujuan *Booking*:** Konfirmasi (setujui/tolak) permintaan jadwal konsultasi dari siswa.
- **Log Riwayat Bimbingan:** Pencatatan hasil diskusi, arahan revisi, dan progres bab.
- **Penetapan Status Siap Sidang:** Mengubah status siswa menjadi Siap Sidang yang secara otomatis mengunci pemesanan jadwal bimbingan baru.

### 3. Siswa
- **Autentikasi:** *Login* menggunakan email/password atau integrasi **Google OAuth**.
- **Pengajuan & Revisi Judul:** Formulir pengajuan judul TA beserta perbaikan apabila berstatus *Perlu Revisi*.
- ***Booking* Jadwal Bimbingan:** Pemilihan slot jadwal sesuai sisa kuota guru pembimbing.
- **Pembatalan Mandiri:** Membatalkan *booking* yang masih berstatus *Menunggu*.
- **Riwayat & Log Bimbingan:** Melihat catatan revisi dari guru pembimbing secara terurut.
- **Cetak Kartu Kendali:** Pratinjau dan cetak Kartu Kendali Bimbingan siap cetak / simpan sebagai PDF melalui fitur cetak browser (`window.print()`).

---

## Aturan Bisnis Sistem

- **Pembatasan Hak Akses (*Role Middleware*):** Setiap peran (Admin, Guru, Siswa) hanya dapat mengakses halaman dan endpoint sesuai otorisasinya.
- **Satu *Booking* Aktif:** Siswa tidak dapat melakukan *booking* jadwal baru jika masih memiliki *booking* berstatus *Menunggu* atau *Disetujui*.
- **Validasi Kuota & *Concurrency*:** Pengurangan kuota slot jadwal menggunakan penguncian baris (`lockForUpdate()`) di dalam *database transaction* untuk mencegah bentrok saat diakses bersamaan.
- **Penguncian Status Siap Sidang:** Siswa yang telah ditetapkan **Siap Sidang** tidak dapat lagi membuat *booking* jadwal baru.

---

## Teknologi yang Digunakan

| Komponen | Teknologi |
| :--- | :--- |
| **Backend** | Laravel 13, PHP 8.3 |
| **Frontend** | Blade Template, Tailwind CSS, Alpine.js |
| **Database** | MySQL |
| **Autentikasi** | Laravel Session Auth & Laravel Socialite (Google OAuth) |
| **Cetak Laporan** | Browser Print (`window.print()`) & CSS Print Media |
| **Build Tool** | Vite, Node.js / NPM |

---

## Struktur Database (6 Tabel Utama)

- `users` — Data akun pengguna (Admin, Guru Pembimbing, Siswa), peran, jurusan, dan relasi *plotting* pembimbing.
- `judul_tas` — Data pengajuan judul Tugas Akhir siswa, status validasi, catatan revisi, dan status siap sidang.
- `bimbingan_schedules` — Data slot jadwal bimbingan yang dibuka oleh guru pembimbing beserta kapasitas kuota.
- `bimbingan_bookings` — Data transaksi pemesanan jadwal bimbingan oleh siswa dan status persetujuan.
- `bimbingan_logs` — Riwayat catatan konsultasi dan arahan revisi pada setiap sesi bimbingan.
- `pengumumen` — Data pengumuman sekolah beserta path lampiran dokumen PDF.

---

## Instalasi Lokal

### Prasyarat
- PHP >= 8.3
- Composer
- Node.js & NPM
- MySQL / MariaDB (misal melalui Laragon atau XAMPP)

### Langkah Instalasi

```bash
# 1. Clone repositori & install dependensi
git clone [https://github.com/fedrianmaulana1-creator/Sibta-SMK-Marhas-Margahayu.git](https://github.com/fedrianmaulana1-creator/Sibta-SMK-Marhas-Margahayu.git)
cd Sibta-SMK-Marhas-Margahayu
composer install
npm install

# 2. Salin file konfigurasi (.env) & generate key
cp .env.example .env
php artisan key:generate

# 3. Setup database MySQL:
#    - Buat database kosong di MySQL dengan nama: sibta
#    - Import file database/sibta.sql ke database sibta
#    - Atau jika mulai dari skema kosong, jalankan: php artisan migrate --seed
#    - Sesuaikan DB_* dan GOOGLE_* (opsional) pada file .env

# 4. Buat storage link, build aset, dan jalankan server lokal
php artisan storage:link
npm run build
php artisan serve
```

Akses aplikasi melalui browser di `http://localhost:8000`.

---

## Pengujian Sistem

Sistem ini telah diuji menggunakan dua metode:
- **Black-Box Testing (*Equivalence Partitioning*):** 16 kasus uji pada 5 modul utama (tingkat keberhasilan **100%**).
- **White-Box Testing (*Basis Path Testing*):** 24 jalur independen berbasis *Cyclomatic Complexity* ($V(G) = 25$) pada *controller* utama dan *callback* OAuth (tingkat keberhasilan **100%**).

---

## Pengembang

- **Fedrian Maulana**
- Program Sarjana Teknik Informatika, Fakultas Industri Kreatif
- Universitas Teknologi Bandung (UTB)
