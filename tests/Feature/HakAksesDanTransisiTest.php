<?php

namespace Tests\Feature;

use App\Enums\Peran;
use App\Enums\StatusKegiatan;
use App\Enums\StatusKelas;
use App\Enums\StatusPendaftaran;
use App\Models\Pendaftaran;
use Tests\TestCase;

class HakAksesDanTransisiTest extends TestCase
{
    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('admin.kelas.index'))->assertRedirect('/login');
    }

    public function test_peserta_tidak_bisa_menerima_pendaftaran(): void
    {
        $kelas = $this->buatKelas();
        $peserta = $this->buatPeserta();
        $d = Pendaftaran::create(['nomor' => 'APP-1', 'peserta_id' => $peserta->id, 'kelas_id' => $kelas->id, 'is_dtsen' => true,
            'status_kegiatan' => StatusKegiatan::Bekerja, 'skor_prioritas' => 0, 'status' => StatusPendaftaran::Menunggu]);

        $this->actingAs($peserta)->post(route('admin.pendaftaran.terima', $d))->assertForbidden();
        $this->assertSame(StatusPendaftaran::Menunggu, $d->fresh()->status);
    }

    public function test_instruktur_lain_tidak_bisa_mencatat_presensi(): void
    {
        $kelas = $this->buatKelas(StatusKelas::Berjalan);
        $lain = $this->buatUser(Peran::Instruktur);

        $this->actingAs($lain)->post(route('instruktur.presensi.update', $kelas->pertemuan->first()), [
            'kehadiran' => [['pendaftaran_id' => 1, 'status' => 'hadir']],
        ])->assertSessionHas('error', 'Anda bukan instruktur kelas ini.');
    }

    public function test_pendaftaran_ditolak_tidak_bisa_diterima(): void
    {
        $kelas = $this->buatKelas();
        $d = Pendaftaran::create(['nomor' => 'APP-1', 'peserta_id' => $this->buatPeserta()->id, 'kelas_id' => $kelas->id, 'is_dtsen' => true,
            'status_kegiatan' => StatusKegiatan::Bekerja, 'skor_prioritas' => 0, 'status' => StatusPendaftaran::Ditolak]);

        $this->actingAs($this->buatUser(Peran::Admin))->post(route('admin.pendaftaran.terima', $d))->assertSessionHas('error');
        $this->assertSame(StatusPendaftaran::Ditolak, $d->fresh()->status);
    }

    public function test_status_kelas_tidak_bisa_mundur_atau_melompat(): void
    {
        $admin = $this->buatUser(Peran::Admin);
        $kelas = $this->buatKelas(StatusKelas::Berjalan);

        $this->actingAs($admin)->post(route('admin.kelas.status', $kelas), ['status' => 'dibuka'])->assertSessionHas('error');
        $this->actingAs($admin)->post(route('admin.kelas.status', $kelas), ['status' => 'selesai'])->assertSessionHas('error');
        $this->assertSame(StatusKelas::Berjalan, $kelas->fresh()->status);
    }

    public function test_kelas_tanpa_pertemuan_tidak_bisa_dibuka(): void
    {
        $kelas = $this->buatKelas(StatusKelas::Draft, hariPertemuan: []);
        $this->actingAs($this->buatUser(Peran::Admin))->post(route('admin.kelas.status', $kelas), ['status' => 'dibuka'])
            ->assertSessionHas('error');
        $this->assertSame(StatusKelas::Draft, $kelas->fresh()->status);
    }

    public function test_mulai_kelas_menolak_otomatis_pendaftaran_yang_menunggu(): void
    {
        $kelas = $this->buatKelas(StatusKelas::Ditutup);
        $base = ['kelas_id' => $kelas->id, 'is_dtsen' => true, 'status_kegiatan' => StatusKegiatan::Bekerja, 'skor_prioritas' => 0];
        Pendaftaran::create($base + ['nomor' => 'A1', 'peserta_id' => $this->buatPeserta()->id, 'status' => StatusPendaftaran::Diterima]);
        $menunggu = Pendaftaran::create($base + ['nomor' => 'A2', 'peserta_id' => $this->buatPeserta()->id, 'status' => StatusPendaftaran::Menunggu]);

        $this->actingAs($this->buatUser(Peran::Admin))->post(route('admin.kelas.status', $kelas), ['status' => 'berjalan']);

        $this->assertSame(StatusPendaftaran::Ditolak, $menunggu->fresh()->status);
        $this->assertDatabaseHas('riwayat_status', ['subjek_id' => $menunggu->id, 'ke' => 'ditolak', 'oleh_user_id' => null]);
    }
}