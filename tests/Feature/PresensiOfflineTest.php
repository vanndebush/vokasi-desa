<?php

namespace Tests\Feature;

use App\Enums\StatusKegiatan;
use App\Enums\StatusKelas;
use App\Enums\StatusPendaftaran;
use App\Models\Pendaftaran;
use Illuminate\Support\Str;
use Tests\TestCase;

class PresensiOfflineTest extends TestCase
{
    public function test_sinkronisasi_ulang_tidak_membuat_data_ganda(): void
    {
        $kelas = $this->buatKelas(StatusKelas::Berjalan);
        $d = Pendaftaran::create(['nomor' => 'APP-1', 'peserta_id' => $this->buatPeserta()->id, 'kelas_id' => $kelas->id,
            'is_dtsen' => true, 'status_kegiatan' => StatusKegiatan::Bekerja, 'skor_prioritas' => 0, 'status' => StatusPendaftaran::Diterima]);
        $pertemuan = $kelas->pertemuan->first();
        $muatan = ['kehadiran' => [['pendaftaran_id' => $d->id, 'status' => 'hadir', 'client_uuid' => (string) Str::uuid()]]];

        $this->actingAs($kelas->instruktur)->postJson(route('instruktur.presensi.update', $pertemuan), $muatan)->assertOk()->assertJson(['tersimpan' => 1]);
        $this->actingAs($kelas->instruktur)->postJson(route('instruktur.presensi.update', $pertemuan), $muatan)->assertOk();

        $this->assertDatabaseCount('kehadiran', 1);
    }

    public function test_presensi_ditolak_jika_kelas_belum_berjalan(): void
    {
        $kelas = $this->buatKelas(StatusKelas::Ditutup);
        $this->actingAs($kelas->instruktur)
            ->postJson(route('instruktur.presensi.update', $kelas->pertemuan->first()), ['kehadiran' => [['pendaftaran_id' => 1, 'status' => 'hadir']]])
            ->assertStatus(422);
    }

    public function test_presensi_pertemuan_yang_belum_berlangsung_ditolak(): void
    {
        $kelas = $this->buatKelas(StatusKelas::Berjalan, hariPertemuan: [3]);
        $this->actingAs($kelas->instruktur)
            ->postJson(route('instruktur.presensi.update', $kelas->pertemuan->first()), ['kehadiran' => [['pendaftaran_id' => 1, 'status' => 'hadir']]])
            ->assertStatus(422);
    }
}