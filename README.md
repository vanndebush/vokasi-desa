# Vokasi Desa

Aplikasi web untuk mengelola siklus satu kelas pelatihan keterampilan pemuda tingkat desa: kelas diumumkan → pemuda mendaftar → admin memutuskan → instruktur mencatat presensi dan nilai → sistem menetapkan kelulusan. Peserta memantau status, jadwal, kehadiran, dan hasilnya sendiri.

Proyek mata kuliah Rekayasa Perangkat Lunak, kelompok Ceria (A11.43UG2), Universitas Dian Nuswantoro.

## Teknologi

- PHP 8.3+, Laravel 13
- MariaDB 10.3+ (MariaDB bawaan XAMPP bisa dipakai)
- Blade + Tailwind CSS 4 (di-build lokal dengan Vite, tanpa CDN, sehingga bisa dipakai tanpa internet)
- JavaScript biasa untuk presensi offline (localStorage)

## Menjalankan dari nol

Prasyarat: PHP 8.3+ (ekstensi `pdo_mysql`, `mbstring`, `intl`, `xml`, `zip`), Composer 2, Node.js 20+, dan MariaDB yang sedang berjalan. Cek dengan `php -v`, `composer -V`, dan `node -v`. Laravel 13 tidak bisa berjalan di PHP 8.2 ke bawah.

1. **Ambil kode**
   ```bash
   git clone https://github.com/vanndebush/vokasi-desa.git
   cd vokasi-desa
   ```
2. **Pasang dependensi**
   ```bash
   composer install
   npm install
   ```
3. **Buat basis data** (sekali saja)

   Buka phpMyAdmin atau HeidiSQL, lalu jalankan SQL berikut. Nama basis data mengandung tanda hubung, jadi wajib diapit tanda backtick.
   ```sql
   CREATE DATABASE `rpl_vokasi-desa` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
4. **Siapkan konfigurasi**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Di Command Prompt Windows, ganti `cp` dengan `copy`.
   `.env.example` memakai pengguna `root` tanpa password (bawaan XAMPP). Bila MariaDB Anda memakai pengguna atau password lain, ubah `DB_USERNAME` dan `DB_PASSWORD` di `.env`. File `.env` tidak ikut di-push.
5. **Buat tabel dan data demo**
   ```bash
   php artisan migrate:fresh --seed
   ```
6. **Build tampilan lalu jalankan**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka http://127.0.0.1:8000.

> Jadwal data demo dihitung dari tanggal saat seeder dijalankan. Jalankan ulang `php artisan migrate:fresh --seed` pada hari demo supaya kelas "berjalan" punya pertemuan hari ini.

## Akun demo

Semua akun memakai password `password`.

| Peran | Email | Keterangan |
|---|---|---|
| Admin | admin@vokasi.test | Siti Rahmawati |
| Instruktur | dewi@vokasi.test | Kelas *Teknik Pengelasan Dasar* (berjalan, presensi hari ini belum diisi) |
| Instruktur | budi@vokasi.test | Kelas *Pengolahan Pangan Lokal* (selesai) dan *Desain Grafis untuk UMKM* (dibuka) |
| Peserta | andi.pratama@vokasi.test | Sudah lulus, bisa mendaftar kelas baru |
| Peserta | siti.aminah@vokasi.test | Lulus tepat di batas (hadir 75%, nilai 75) |
| Peserta | nur.aisyah@vokasi.test | Tidak lulus (nilai akhir 74,5) |
| Peserta | rina.lestari@vokasi.test | Sedang mengikuti kelas berjalan |
| Peserta | yoga.saputra@vokasi.test | Usia 31: pendaftaran akan ditolak (batas 16–30) |
| Peserta | lina.marlina@vokasi.test | NIK di luar wilayah program: pendaftaran akan ditolak |

## Aturan bisnis utama

Semua aturan ditegakkan di server (bukan hanya di antarmuka). Angkanya ada di `config/vokasi.php`.

| Kode | Aturan | Tempat di kode |
|---|---|---|
| REQ-F01 | NIK 16 digit, unik, dan digit 7–12 cocok dengan tanggal lahir (perempuan +40) | `app/Support/Nik.php`, `RegisterController` |
| REQ-D01 | Usia 16–30 tahun saat mendaftar (UU 40/2009 Pasal 1 angka 1); 6 digit awal NIK = kode wilayah program | `app/Services/KelayakanPendaftaran.php` |
| REQ-D04 | Satu peserta hanya boleh punya satu pendaftaran aktif | `KelayakanPendaftaran` |
| REQ-D05 | Skor prioritas: DTSEN, NEET, usia ≤ 24 (rentang NEET BPS), belum pernah ikut (masing-masing 25) | `KelayakanPendaftaran::hitungSkor` |
| REQ-D02 | ⌈40% × kuota⌉ kursi dicadangkan untuk peserta DTSEN selama pendaftaran dibuka | `app/Services/KeputusanPendaftaran.php` |
| REQ-F04 | Lulus jika hadir ≥75% (hanya "hadir") dan (tugas + praktik)/2 ≥75 | `app/Services/EvaluasiKelulusan.php` |
| REQ-N01 | Presensi tetap tercatat saat offline, dikirim otomatis saat online | `resources/js/presensi-offline.js`, `PencatatanPresensi` |
| REQ-N03 | Hak akses per peran (HTTP 403) | `app/Http/Middleware/PastikanPeran.php` |
| REQ-F07 | Riwayat setiap perubahan status (siapa, kapan) | `app/Models/Concerns/PunyaStatus.php` |
| REQ-D03 | Nomor bukti keikutsertaan `VD/{tahun}/K{kelas}/{urut}` hanya untuk peserta lulus | `EvaluasiKelulusan::finalisasi` |
| REQ-N04 | Tanpa gulir samping di layar 360 px (tabel ditumpuk, menu burger) dan tanpa aset dari internet | `resources/css/app.css`, `resources/js/tabel-responsif.js` |
| Keamanan | Login ditahan 60 detik setelah 5 kali gagal (per email + alamat IP) | `app/Http/Controllers/Auth/LoginController.php` |

State machine:
- **Kelas:** `draft → dibuka → ditutup → berjalan → selesai` (lihat `app/Enums/StatusKelas.php`)
- **Pendaftaran:** `menunggu → diterima | ditolak`, `diterima → lulus | tidak_lulus` (lihat `app/Enums/StatusPendaftaran.php`)

## Pengujian otomatis

```bash
php artisan test
```

Uji memakai SQLite di memori, jadi tidak mengubah basis data MariaDB.

## Di luar lingkup

Notifikasi WhatsApp/SMS/email, integrasi nyata dengan Dukcapil/DTSEN/Disnaker (status DTSEN berupa pernyataan peserta yang diverifikasi admin), unggah dokumen, wawancara, persetujuan berjenjang, AK/I, penyaluran kerja, laporan/ekspor, dan cetak PDF bukti keikutsertaan (aplikasi hanya menerbitkan nomornya; sertifikat kompetensi wewenang LSP berlisensi BNSP).

## Video demo

Tautan: -

## Struktur repositori

- `app/`, `resources/`, `routes/`, `database/`, `tests/`: kode aplikasi
- `docs/`: PDF dokumen proyek tiap gate
- `diagram/`: berkas sumber seluruh diagram