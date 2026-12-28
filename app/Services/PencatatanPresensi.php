<?php

namespace App\Services;

use App\Enums\StatusKehadiran;
use App\Enums\StatusKelas;
use App\Enums\StatusPendaftaran;
use App\Exceptions\AturanBisnisException;
use App\Models\Kehadiran;
use App\Models\Pertemuan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PencatatanPresensi
{
    public function simpan(Pertemuan $pertemuan, User $instruktur, array $daftar): int
    {
        $kelas = $pertemuan->kelas;

        if ($kelas->instruktur_id !== $instruktur->id) {
            throw new AturanBisnisException('Anda bukan instruktur kelas ini.');
        }
        if ($kelas->status !== StatusKelas::Berjalan) {
            throw new AturanBisnisException('Presensi hanya bisa dicatat saat kelas berjalan.');
        }
        if (! $pertemuan->sudahLewat()) {
            throw new AturanBisnisException('Presensi belum bisa dicatat untuk pertemuan yang belum berlangsung.');
        }

        $idDiterima = $kelas->pendaftaran()
            ->where('status', StatusPendaftaran::Diterima)
            ->pluck('id')->all();

        return DB::transaction(function () use ($pertemuan, $instruktur, $daftar, $idDiterima) {
            $tersimpan = 0;
            foreach ($daftar as $baris) {
                if (! in_array((int) $baris['pendaftaran_id'], $idDiterima, true)) {
                    throw new AturanBisnisException('Ada peserta yang tidak terdaftar sebagai peserta diterima di kelas ini.');
                }

                Kehadiran::updateOrCreate(
                    ['pendaftaran_id' => $baris['pendaftaran_id'], 'pertemuan_id' => $pertemuan->id],
                    [
                        'status' => StatusKehadiran::from($baris['status']),
                        'dicatat_oleh' => $instruktur->id,
                        'client_uuid' => $baris['client_uuid'] ?? null,
                    ],
                );
                $tersimpan++;
            }

            return $tersimpan;
        });
    }
}