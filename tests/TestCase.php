<?php

namespace Tests;

use App\Enums\Peran;
use App\Enums\StatusKelas;
use App\Models\KelasPelatihan;
use App\Models\ProfilPeserta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Carbon;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    private int $urut = 0;

    protected function buatUser(Peran $peran): User
    {
        $this->urut++;

        return User::create([
            'name' => ucfirst($peran->value).' '.$this->urut,
            'email' => "{$peran->value}{$this->urut}@uji.test",
            'password' => 'password',
            'peran' => $peran,
        ]);
    }

    protected function buatPeserta(?Carbon $tanggalLahir = null, string $wilayah = '337401', string $jk = 'L'): User
    {
        $user = $this->buatUser(Peran::Peserta);
        $lahir = $tanggalLahir ?? today()->subYears(22);
        $hari = $lahir->day + ($jk === 'P' ? 40 : 0);

        ProfilPeserta::create([
            'user_id' => $user->id,
            'nik' => $wilayah.sprintf('%02d', $hari).$lahir->format('my').sprintf('%04d', $this->urut),
            'tanggal_lahir' => $lahir,
            'jenis_kelamin' => $jk,
            'no_hp' => '081234567890',
        ]);

        return $user->fresh();
    }

    protected function buatKelas(StatusKelas $status = StatusKelas::Dibuka, int $kuota = 10, array $hariPertemuan = [-7, -3, 0, 0], ?User $instruktur = null): KelasPelatihan
    {
        $kelas = KelasPelatihan::create([
            'nama' => 'Kelas Uji', 'lokasi' => 'Balai Desa',
            'instruktur_id' => ($instruktur ?? $this->buatUser(Peran::Instruktur))->id,
            'kuota' => $kuota, 'tanggal_mulai' => today()->subDays(30), 'tanggal_selesai' => today()->addDays(30),
            'status' => $status,
        ]);
        foreach ($hariPertemuan as $selisih) {
            $kelas->pertemuan()->create(['tanggal' => today()->addDays($selisih), 'jam_mulai' => '09:00', 'jam_selesai' => '12:00', 'topik' => 'Topik']);
        }

        return $kelas;
    }
}