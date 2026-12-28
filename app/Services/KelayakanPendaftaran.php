<?php

namespace App\Services;

use App\Enums\StatusKegiatan;
use App\Enums\StatusKelas;
use App\Enums\StatusPendaftaran;
use App\Exceptions\AturanBisnisException;
use App\Models\KelasPelatihan;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Support\Nik;
use Carbon\CarbonInterface;

class KelayakanPendaftaran
{
    public function periksa(User $peserta, KelasPelatihan $kelas, ?CarbonInterface $padaTanggal = null): array
    {
        $tanggal = $padaTanggal ?? today();
        $profil = $peserta->profil;
        $alasan = [];

        if ($kelas->status !== StatusKelas::Dibuka) {
            $alasan[] = 'Pendaftaran kelas ini tidak sedang dibuka.';
        }

        $usia = $this->usia($profil->tanggal_lahir, $tanggal);
        $min = config('vokasi.usia_min');
        $maks = config('vokasi.usia_maks');
        if ($usia < $min || $usia > $maks) {
            $alasan[] = "Usia Anda {$usia} tahun, sedangkan syaratnya {$min}–{$maks} tahun.";
        }

        $wilayah = (new Nik($profil->nik))->kodeWilayah();
        if ($wilayah !== config('vokasi.kode_wilayah')) {
            $alasan[] = "Kode wilayah NIK ({$wilayah}) bukan wilayah program (".config('vokasi.kode_wilayah').').';
        }

        $punyaAktif = $peserta->pendaftaran()
            ->whereIn('status', [StatusPendaftaran::Menunggu, StatusPendaftaran::Diterima])
            ->exists();
        if ($punyaAktif) {
            $alasan[] = 'Anda masih punya pendaftaran aktif (menunggu keputusan atau sedang mengikuti kelas).';
        }

        if ($peserta->pendaftaran()->where('kelas_id', $kelas->id)->exists()) {
            $alasan[] = 'Anda sudah pernah mendaftar di kelas ini.';
        }

        return $alasan;
    }

    public function hitungSkor(User $peserta, bool $isDtsen, StatusKegiatan $kegiatan, ?CarbonInterface $padaTanggal = null): int
    {
        $tanggal = $padaTanggal ?? today();
        $skor = 0;

        if ($isDtsen) {
            $skor += 25;
        }
        if ($kegiatan === StatusKegiatan::TidakKetiganya) {
            $skor += 25;
        }
        if ($this->usia($peserta->profil->tanggal_lahir, $tanggal) <= config('vokasi.usia_prioritas_maks')) {
            $skor += 25;
        }
        $pernahIkut = $peserta->pendaftaran()->whereIn('status', [
            StatusPendaftaran::Diterima, StatusPendaftaran::Lulus, StatusPendaftaran::TidakLulus,
        ])->exists();
        if (! $pernahIkut) {
            $skor += 25;
        }

        return $skor;
    }

    public function daftarkan(User $peserta, KelasPelatihan $kelas, bool $isDtsen, StatusKegiatan $kegiatan): Pendaftaran
    {
        $alasan = $this->periksa($peserta, $kelas);
        if ($alasan !== []) {
            throw new AturanBisnisException('Pendaftaran ditolak: '.implode(' ', $alasan));
        }

        $pendaftaran = Pendaftaran::create([
            'nomor' => Pendaftaran::nomorBerikutnya(),
            'peserta_id' => $peserta->id,
            'kelas_id' => $kelas->id,
            'is_dtsen' => $isDtsen,
            'status_kegiatan' => $kegiatan,
            'skor_prioritas' => $this->hitungSkor($peserta, $isDtsen, $kegiatan),
            'status' => StatusPendaftaran::Menunggu,
        ]);
        $pendaftaran->catatStatusAwal($peserta, 'Pendaftaran dikirim peserta');

        return $pendaftaran;
    }

    public function usia(CarbonInterface $tanggalLahir, CarbonInterface $padaTanggal): int
    {
        return (int) $tanggalLahir->diffInYears($padaTanggal);
    }
}