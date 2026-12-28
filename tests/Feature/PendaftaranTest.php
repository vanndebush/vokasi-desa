<?php

namespace Tests\Feature;

use App\Enums\StatusKelas;
use App\Enums\StatusPendaftaran;
use App\Models\Pendaftaran;
use Tests\TestCase;

class PendaftaranTest extends TestCase
{
    private function kirim($peserta, $kelas, array $data = [])
    {
        return $this->actingAs($peserta)->post(route('peserta.pendaftaran.store', $kelas),
            $data + ['status_kegiatan' => 'tidak_ketiganya', 'pernyataan' => '1']);
    }

    public function test_batas_usia(): void
    {
        foreach ([16 => false, 17 => true, 35 => true, 36 => false] as $usia => $layak) {
            $kelas = $this->buatKelas();
            $peserta = $this->buatPeserta(today()->subYears($usia));
            $this->kirim($peserta, $kelas);
            $this->assertSame($layak, Pendaftaran::where('peserta_id', $peserta->id)->exists(), "usia {$usia}");
        }
    }

    public function test_usia_36_kurang_sehari_masih_35_tahun(): void
    {
        $peserta = $this->buatPeserta(today()->subYears(36)->addDay());
        $this->kirim($peserta, $this->buatKelas());
        $this->assertDatabaseCount('pendaftaran', 1);
    }

    public function test_nik_di_luar_wilayah_ditolak_dan_tidak_dibuat(): void
    {
        $peserta = $this->buatPeserta(wilayah: '337502');
        $this->kirim($peserta, $this->buatKelas())->assertSessionHas('error');
        $this->assertDatabaseCount('pendaftaran', 0);
    }

    public function test_pendaftaran_aktif_kedua_ditolak(): void
    {
        $peserta = $this->buatPeserta();
        $this->kirim($peserta, $this->buatKelas());
        $this->kirim($peserta, $this->buatKelas())->assertSessionHas('error');
        $this->assertDatabaseCount('pendaftaran', 1);
    }

    public function test_kelas_yang_tidak_dibuka_menolak_pendaftaran(): void
    {
        $kelas = $this->buatKelas(StatusKelas::Draft);
        $this->kirim($this->buatPeserta(), $kelas)->assertSessionHas('error');
        $this->assertDatabaseCount('pendaftaran', 0);
    }

    public function test_skor_prioritas_dihitung_sistem(): void
    {
        $peserta = $this->buatPeserta(today()->subYears(31));
        $this->kirim($peserta, $this->buatKelas(), ['is_dtsen' => '1', 'status_kegiatan' => 'bekerja']);
        $d = Pendaftaran::first();
        $this->assertSame(50, $d->skor_prioritas);
        $this->assertSame(StatusPendaftaran::Menunggu, $d->status);
        $this->assertDatabaseHas('riwayat_status', ['subjek_id' => $d->id, 'ke' => 'menunggu', 'oleh_user_id' => $peserta->id]);
    }
}