<?php

namespace Tests\Feature;

use App\Enums\StatusKegiatan;
use App\Enums\StatusKelas;
use App\Enums\StatusPendaftaran;
use App\Models\HasilPelatihan;
use App\Models\KelasPelatihan;
use App\Models\Kehadiran;
use App\Models\Pendaftaran;
use App\Services\EvaluasiKelulusan;
use Tests\TestCase;

class KelulusanTest extends TestCase
{
    public function test_batas_aturan_kelulusan(): void
    {
        $e = app(EvaluasiKelulusan::class);
        $this->assertTrue($e->lulus(75, 75));
        $this->assertFalse($e->lulus(74.99, 100));
        $this->assertFalse($e->lulus(100, $e->nilaiAkhir(74, 75)));
        $this->assertTrue($e->lulus(100, $e->nilaiAkhir(75, 76)));
    }

    private function pesertaDengan(KelasPelatihan $kelas, array $statusHadir, ?array $nilai): Pendaftaran
    {
        $d = Pendaftaran::create([
            'nomor' => 'APP-'.uniqid(), 'peserta_id' => $this->buatPeserta()->id, 'kelas_id' => $kelas->id,
            'is_dtsen' => false, 'status_kegiatan' => StatusKegiatan::Bekerja, 'skor_prioritas' => 0,
            'status' => StatusPendaftaran::Diterima,
        ]);
        foreach ($kelas->pertemuan as $i => $p) {
            if (isset($statusHadir[$i])) {
                Kehadiran::create(['pendaftaran_id' => $d->id, 'pertemuan_id' => $p->id, 'status' => $statusHadir[$i], 'dicatat_oleh' => $kelas->instruktur_id]);
            }
        }
        if ($nilai) {
            HasilPelatihan::create(['pendaftaran_id' => $d->id, 'nilai_tugas' => $nilai[0], 'nilai_praktik' => $nilai[1]]);
        }

        return $d;
    }

    public function test_finalisasi_menetapkan_kelulusan_dan_sertifikat(): void
    {
        $kelas = $this->buatKelas(StatusKelas::Berjalan, hariPertemuan: [-9, -6, -3, -1]);
        $lulus = $this->pesertaDengan($kelas, ['hadir', 'hadir', 'izin', 'hadir'], [75, 75]);
        $kurangHadir = $this->pesertaDengan($kelas, ['hadir', 'sakit', 'alpa', 'hadir'], [90, 90]);

        $this->actingAs($kelas->instruktur)->post(route('instruktur.kelas.finalisasi', $kelas))->assertSessionHas('sukses');

        $this->assertSame(StatusKelas::Selesai, $kelas->fresh()->status);
        $this->assertSame(StatusPendaftaran::Lulus, $lulus->fresh()->status);
        $this->assertNotNull($lulus->hasil->fresh()->nomor_sertifikat);
        $this->assertSame(StatusPendaftaran::TidakLulus, $kurangHadir->fresh()->status);
        $this->assertNull($kurangHadir->hasil->fresh()->nomor_sertifikat);
    }

    public function test_finalisasi_ditolak_jika_presensi_belum_lengkap(): void
    {
        $kelas = $this->buatKelas(StatusKelas::Berjalan, hariPertemuan: [-3, -1]);
        $this->pesertaDengan($kelas, ['hadir'], [80, 80]);

        $this->actingAs($kelas->instruktur)->post(route('instruktur.kelas.finalisasi', $kelas))->assertSessionHas('error');
        $this->assertSame(StatusKelas::Berjalan, $kelas->fresh()->status);
    }

    public function test_nilai_terkunci_setelah_kelas_selesai(): void
    {
        $kelas = $this->buatKelas(StatusKelas::Berjalan, hariPertemuan: [-1]);
        $d = $this->pesertaDengan($kelas, ['hadir'], [80, 80]);
        $this->actingAs($kelas->instruktur)->post(route('instruktur.kelas.finalisasi', $kelas));

        $this->actingAs($kelas->instruktur)->post(route('instruktur.nilai.update', $d->fresh()), ['nilai_tugas' => 10, 'nilai_praktik' => 10])
            ->assertSessionHas('error');
        $this->assertSame(80, $d->hasil->fresh()->nilai_tugas);
    }
}