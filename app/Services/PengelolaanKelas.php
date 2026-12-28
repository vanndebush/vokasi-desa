<?php

namespace App\Services;

use App\Enums\StatusKelas;
use App\Enums\StatusPendaftaran;
use App\Exceptions\AturanBisnisException;
use App\Models\KelasPelatihan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PengelolaanKelas
{
    public function ubahStatus(KelasPelatihan $kelas, StatusKelas $tujuan, User $admin): void
    {
        if ($tujuan === StatusKelas::Selesai) {
            throw new AturanBisnisException('Kelas hanya bisa diselesaikan oleh instruktur melalui finalisasi.');
        }

        if ($tujuan === StatusKelas::Dibuka && $kelas->pertemuan()->count() === 0) {
            throw new AturanBisnisException('Tambahkan minimal satu pertemuan sebelum membuka pendaftaran.');
        }

        if ($tujuan === StatusKelas::Berjalan && $kelas->pesertaDiterima()->count() === 0) {
            throw new AturanBisnisException('Kelas belum punya peserta yang diterima.');
        }

        DB::transaction(function () use ($kelas, $tujuan, $admin) {
            $kelas->pindahStatus($tujuan, $admin);

            if ($tujuan === StatusKelas::Berjalan) {
                $kelas->pendaftaran()->where('status', StatusPendaftaran::Menunggu)->get()
                    ->each(function ($pendaftaran) {
                        $pendaftaran->alasan_penolakan = 'Kelas sudah dimulai sebelum pendaftaran diputuskan.';
                        $pendaftaran->pindahStatus(StatusPendaftaran::Ditolak, null, $pendaftaran->alasan_penolakan);
                    });
            }
        });
    }

    public function pastikanBisaDiubah(KelasPelatihan $kelas): void
    {
        if (! in_array($kelas->status, [StatusKelas::Draft, StatusKelas::Dibuka, StatusKelas::Ditutup], true)) {
            throw new AturanBisnisException('Data kelas tidak bisa diubah setelah kelas berjalan.');
        }
    }
}