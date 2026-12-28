<?php

namespace Database\Seeders;

use App\Enums\Peran;
use App\Enums\StatusKegiatan;
use App\Enums\StatusKelas;
use App\Models\KelasPelatihan;
use App\Models\Pendaftaran;
use App\Models\ProfilPeserta;
use App\Models\User;
use App\Services\EvaluasiKelulusan;
use App\Services\KelayakanPendaftaran;
use App\Services\KeputusanPendaftaran;
use App\Services\PencatatanPresensi;
use App\Services\PengelolaanKelas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    private User $admin;

    private int $urutNik = 1;

    private Carbon $hariIni;

    public function run(): void
    {
        $hariIni = $this->hariIni = today();

        $this->admin = User::create(['name' => 'Siti Rahmawati', 'email' => 'admin@vokasi.test', 'password' => 'password', 'peran' => Peran::Admin]);
        $budi = User::create(['name' => 'Budi Santoso', 'email' => 'budi@vokasi.test', 'password' => 'password', 'peran' => Peran::Instruktur]);
        $dewi = User::create(['name' => 'Dewi Anggraini', 'email' => 'dewi@vokasi.test', 'password' => 'password', 'peran' => Peran::Instruktur]);
        $rahmat = User::create(['name' => 'Rahmat Hidayat', 'email' => 'rahmat@vokasi.test', 'password' => 'password', 'peran' => Peran::Instruktur]);

        $this->waktu($hariIni->copy()->subDays(75));
        $k1 = $this->buatKelas('Pengolahan Pangan Lokal', 'Mengolah hasil kebun desa menjadi produk pangan yang higienis dan siap dipasarkan.',
            $budi, 8, $hariIni->copy()->subDays(60), $hariIni->copy()->subDays(39), [-60, -53, -46, -39], ['Keamanan pangan', 'Pengolahan keripik', 'Pengemasan', 'Uji produk']);
        $this->ubahKelas($k1, StatusKelas::Dibuka);

        $this->waktu($hariIni->copy()->subDays(70));
        $p1 = [
            'andi' => $this->daftar($k1, 'Andi Pratama', 'L', 21, true, StatusKegiatan::TidakKetiganya),
            'siti' => $this->daftar($k1, 'Siti Aminah', 'P', 24, true, StatusKegiatan::TidakKetiganya),
            'rizky' => $this->daftar($k1, 'Rizky Maulana', 'L', 26, false, StatusKegiatan::Bekerja),
            'nur' => $this->daftar($k1, 'Nur Aisyah', 'P', 19, false, StatusKegiatan::Sekolah),
            'fajar' => $this->daftar($k1, 'Fajar Nugroho', 'L', 28, false, StatusKegiatan::TidakKetiganya),
            'dimas' => $this->daftar($k1, 'Dimas Saputra', 'L', 23, false, StatusKegiatan::Bekerja),
        ];
        $this->waktu($hariIni->copy()->subDays(65));
        foreach ($p1 as $d) {
            $this->terima($d);
        }
        $this->waktu($hariIni->copy()->subDays(62));
        $this->ubahKelas($k1, StatusKelas::Ditutup);
        $this->waktu($hariIni->copy()->subDays(60));
        $this->ubahKelas($k1, StatusKelas::Berjalan);

        $this->presensiKelas($k1, $budi, [
            'andi' => ['hadir', 'hadir', 'hadir', 'hadir'],
            'siti' => ['hadir', 'hadir', 'sakit', 'hadir'],
            'rizky' => ['hadir', 'alpa', 'alpa', 'hadir'],
            'nur' => ['hadir', 'hadir', 'hadir', 'hadir'],
            'fajar' => ['hadir', 'hadir', 'hadir', 'hadir'],
            'dimas' => ['hadir', 'izin', 'hadir', 'hadir'],
        ], $p1);
        $this->nilai($budi, $p1, [
            'andi' => [80, 84], 'siti' => [75, 75], 'rizky' => [85, 90],
            'nur' => [74, 75],
            'fajar' => [70, 88], 'dimas' => [78, 80],
        ]);
        $this->waktu($hariIni->copy()->subDays(38));
        app(EvaluasiKelulusan::class)->finalisasi($k1->fresh(), $budi);

        $this->waktu($hariIni->copy()->subDays(32));
        $k2 = $this->buatKelas('Teknik Pengelasan Dasar', 'Keselamatan kerja dan keterampilan dasar las listrik untuk kebutuhan bengkel desa.',
            $dewi, 10, $hariIni->copy()->subDays(14), $hariIni->copy()->addDays(7), [-14, -10, -7, 0], ['K3 pengelasan', 'Las listrik dasar', 'Sambungan tumpul', 'Proyek pagar']);
        $this->ubahKelas($k2, StatusKelas::Dibuka);

        $this->waktu($hariIni->copy()->subDays(28));
        $p2 = [
            'rina' => $this->daftar($k2, 'Rina Lestari', 'P', 22, true, StatusKegiatan::TidakKetiganya),
            'agus' => $this->daftar($k2, 'Agus Setiawan', 'L', 32, false, StatusKegiatan::Bekerja),
            'putri' => $this->daftar($k2, 'Putri Ayu', 'P', 20, true, StatusKegiatan::TidakKetiganya),
            'bayu' => $this->daftar($k2, 'Bayu Kurniawan', 'L', 25, false, StatusKegiatan::TidakKetiganya),
            'wulan' => $this->daftar($k2, 'Wulan Sari', 'P', 27, true, StatusKegiatan::Pelatihan),
            'eko' => $this->daftar($k2, 'Eko Prasetyo', 'L', 34, false, StatusKegiatan::Bekerja),
            'indah' => $this->daftar($k2, 'Indah Permata', 'P', 18, false, StatusKegiatan::Sekolah),
        ];
        $hendra = $this->daftar($k2, 'Hendra Wijaya', 'L', 30, false, StatusKegiatan::Bekerja);
        $this->waktu($hariIni->copy()->subDays(20));
        foreach (['rina', 'putri', 'wulan', 'agus', 'bayu', 'eko', 'indah'] as $kunci) {
            $this->terima($p2[$kunci]);
        }
        $this->waktu($hariIni->copy()->subDays(16));
        $this->ubahKelas($k2, StatusKelas::Ditutup);
        $this->waktu($hariIni->copy()->subDays(14));
        $this->ubahKelas($k2, StatusKelas::Berjalan);

        $this->presensiKelas($k2, $dewi, [
            'rina' => ['hadir', 'hadir', 'hadir'],
            'agus' => ['hadir', 'alpa', 'hadir'],
            'putri' => ['hadir', 'hadir', 'sakit'],
            'bayu' => ['hadir', 'hadir', 'hadir'],
            'wulan' => ['izin', 'hadir', 'hadir'],
            'eko' => ['hadir', 'hadir', 'alpa'],
            'indah' => ['hadir', 'hadir', 'hadir'],
        ], $p2);
        $this->waktu($hariIni->copy()->subDays(7));
        $this->nilai($dewi, $p2, ['rina' => [82, 85], 'bayu' => [78, 80], 'indah' => [90, 86], 'agus' => [70, 76]]);

        $this->waktu($hariIni->copy()->subDays(6));
        $k3 = $this->buatKelas('Desain Grafis untuk UMKM', 'Membuat materi promosi digital dan identitas visual sederhana untuk usaha lokal.',
            $budi, 5, $hariIni->copy()->addDays(10), $hariIni->copy()->addDays(31), [10, 17, 24, 31], ['Dasar desain', 'Logo & warna', 'Konten media sosial', 'Proyek akhir']);
        $this->ubahKelas($k3, StatusKelas::Dibuka);

        $this->waktu($hariIni->copy()->subDays(4));
        $p3 = [
            'galih' => $this->daftar($k3, 'Galih Ramadhan', 'L', 22, false, StatusKegiatan::TidakKetiganya),
            'tika' => $this->daftar($k3, 'Tika Rahayu', 'P', 25, false, StatusKegiatan::Bekerja),
            'yusuf' => $this->daftar($k3, 'Yusuf Hidayat', 'L', 29, false, StatusKegiatan::Sekolah),
            'sari' => $this->daftar($k3, 'Sari Dewi', 'P', 23, true, StatusKegiatan::TidakKetiganya),
        ];
        $this->waktu($hariIni->copy()->subDays(2));
        foreach (['galih', 'tika', 'yusuf'] as $kunci) {
            $this->terima($p3[$kunci]);
        }
        app(KeputusanPendaftaran::class)->tolak($p3['sari'], $this->admin, 'Bukti terdaftar DTSEN tidak dapat ditunjukkan.');

        $this->waktu($hariIni->copy()->subDay());
        $this->daftar($k3, 'Maya Safitri', 'P', 20, true, StatusKegiatan::TidakKetiganya);
        $this->daftar($k3, 'Ilham Fauzi', 'L', 24, true, StatusKegiatan::Bekerja);
        $this->daftar($k3, 'Nadia Putri', 'P', 21, false, StatusKegiatan::TidakKetiganya);
        $this->daftar($k3, 'Arif Budiman', 'L', 31, false, StatusKegiatan::Bekerja);

        $this->buatKelas('Servis Sepeda Motor', 'Perawatan berkala dan perbaikan ringan sepeda motor.',
            $rahmat, 12, $hariIni->copy()->addDays(40), $hariIni->copy()->addDays(70), [], []);

        $this->waktu($hariIni);
        $this->buatPeserta('Yoga Saputra', 'L', 37);
        $this->buatPeserta('Lina Marlina', 'P', 22, wilayah: '337502');

        Carbon::setTestNow();
    }

    private function waktu(Carbon $saat): void
    {
        Carbon::setTestNow($saat->copy()->setTime(9, 0));
    }

    private function buatKelas(string $nama, string $deskripsi, User $instruktur, int $kuota, Carbon $mulai, Carbon $selesai, array $hariPertemuan, array $topik): KelasPelatihan
    {
        $kelas = KelasPelatihan::create([
            'nama' => $nama, 'deskripsi' => $deskripsi, 'lokasi' => 'Balai Desa Sukamaju',
            'instruktur_id' => $instruktur->id, 'kuota' => $kuota,
            'tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai, 'status' => StatusKelas::Draft,
        ]);
        $kelas->catatStatusAwal($this->admin, 'Kelas dibuat');

        foreach ($hariPertemuan as $i => $selisih) {
            $kelas->pertemuan()->create([
                'tanggal' => $this->hariIni->copy()->addDays($selisih),
                'jam_mulai' => '09:00', 'jam_selesai' => '12:00', 'topik' => $topik[$i],
            ]);
        }

        return $kelas;
    }

    private function ubahKelas(KelasPelatihan $kelas, StatusKelas $tujuan): void
    {
        app(PengelolaanKelas::class)->ubahStatus($kelas->fresh(), $tujuan, $this->admin);
    }

    private function buatPeserta(string $nama, string $jk, int $usia, string $wilayah = '337401'): User
    {
        $email = Str::of($nama)->lower()->replace(' ', '.').'@vokasi.test';
        $lahir = today()->copy()->subYears($usia)->subDays(40 + $this->urutNik * 9);
        $hari = $lahir->day + ($jk === 'P' ? 40 : 0);
        $nik = $wilayah.sprintf('%02d', $hari).$lahir->format('my').sprintf('%04d', $this->urutNik++);

        $user = User::create(['name' => $nama, 'email' => (string) $email, 'password' => 'password', 'peran' => Peran::Peserta]);
        ProfilPeserta::create([
            'user_id' => $user->id, 'nik' => $nik, 'tanggal_lahir' => $lahir,
            'jenis_kelamin' => $jk, 'no_hp' => '0812'.sprintf('%08d', 31000000 + $this->urutNik),
        ]);

        return $user;
    }

    private function daftar(KelasPelatihan $kelas, string $nama, string $jk, int $usia, bool $dtsen, StatusKegiatan $kegiatan): Pendaftaran
    {
        $user = User::where('name', $nama)->first() ?? $this->buatPeserta($nama, $jk, $usia);

        return app(KelayakanPendaftaran::class)->daftarkan($user, $kelas->fresh(), $dtsen, $kegiatan);
    }

    private function terima(Pendaftaran $pendaftaran): void
    {
        app(KeputusanPendaftaran::class)->terima($pendaftaran->fresh(), $this->admin);
    }

    private function presensiKelas(KelasPelatihan $kelas, User $instruktur, array $data, array $pendaftaran): void
    {
        foreach ($kelas->pertemuan()->get() as $i => $pertemuan) {
            $baris = [];
            foreach ($data as $kunci => $statusPerPertemuan) {
                if (isset($statusPerPertemuan[$i])) {
                    $baris[] = ['pendaftaran_id' => $pendaftaran[$kunci]->id, 'status' => $statusPerPertemuan[$i]];
                }
            }
            if ($baris === []) {
                continue;
            }
            $this->waktu($pertemuan->tanggal->copy());
            app(PencatatanPresensi::class)->simpan($pertemuan, $instruktur, $baris);
        }
    }

    private function nilai(User $instruktur, array $pendaftaran, array $nilai): void
    {
        foreach ($nilai as $kunci => [$tugas, $praktik]) {
            app(EvaluasiKelulusan::class)->simpanNilai($pendaftaran[$kunci]->fresh(), $instruktur, $tugas, $praktik);
        }
    }
}