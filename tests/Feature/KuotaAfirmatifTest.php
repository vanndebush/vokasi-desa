<?php

namespace Tests\Feature;

use App\Enums\Peran;
use App\Enums\StatusKegiatan;
use App\Enums\StatusKelas;
use App\Enums\StatusPendaftaran;
use App\Models\KelasPelatihan;
use App\Models\Pendaftaran;
use Tests\TestCase;

class KuotaAfirmatifTest extends TestCase
{
    private function pendaftar(KelasPelatihan $kelas, bool $dtsen, StatusPendaftaran $status = StatusPendaftaran::Menunggu): Pendaftaran
    {
        static $n = 0;
        $n++;

        return Pendaftaran::create([
            'nomor' => "APP-T{$n}", 'peserta_id' => $this->buatPeserta()->id, 'kelas_id' => $kelas->id,
            'is_dtsen' => $dtsen, 'status_kegiatan' => StatusKegiatan::Bekerja, 'skor_prioritas' => 0, 'status' => $status,
        ]);
    }

    private function terima(Pendaftaran $d)
    {
        return $this->actingAs($this->buatUser(Peran::Admin))->post(route('admin.pendaftaran.terima', $d));
    }

    public function test_baris_1_kuota_penuh_ditolak(): void
    {
        $kelas = $this->buatKelas(kuota: 1);
        $this->pendaftar($kelas, true, StatusPendaftaran::Diterima);
        $d = $this->pendaftar($kelas, true);
        $this->terima($d)->assertSessionHas('error', 'Kuota kelas sudah penuh.');
        $this->assertSame(StatusPendaftaran::Menunggu, $d->fresh()->status);
    }

    public function test_baris_2_dtsen_boleh_diterima(): void
    {
        $kelas = $this->buatKelas(kuota: 5);
        $d = $this->pendaftar($kelas, true);
        $this->terima($d)->assertSessionHas('sukses');
        $this->assertSame(StatusPendaftaran::Diterima, $d->fresh()->status);
    }

    public function test_baris_3_non_dtsen_boleh_saat_pendaftaran_ditutup(): void
    {
        $kelas = $this->buatKelas(StatusKelas::Ditutup, kuota: 5);
        foreach (range(1, 3) as $_) {
            $this->pendaftar($kelas, false, StatusPendaftaran::Diterima);
        }
        $d = $this->pendaftar($kelas, false);
        $this->terima($d)->assertSessionHas('sukses');
    }

    public function test_baris_4_non_dtsen_boleh_jika_masih_ada_kursi_umum(): void
    {
        $kelas = $this->buatKelas(kuota: 5);
        foreach (range(1, 2) as $_) {
            $this->pendaftar($kelas, false, StatusPendaftaran::Diterima);
        }
        $d = $this->pendaftar($kelas, false);
        $this->terima($d)->assertSessionHas('sukses');
    }

    public function test_baris_5_non_dtsen_ditolak_jika_memakan_kursi_cadangan(): void
    {
        $kelas = $this->buatKelas(kuota: 5);
        foreach (range(1, 3) as $_) {
            $this->pendaftar($kelas, false, StatusPendaftaran::Diterima);
        }
        $d = $this->pendaftar($kelas, false);
        $this->terima($d)->assertSessionHas('error');
        $this->assertSame(StatusPendaftaran::Menunggu, $d->fresh()->status);
    }
}