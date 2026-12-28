<?php

namespace App\Services;

use App\Enums\StatusKelas;
use App\Enums\StatusPendaftaran;
use App\Exceptions\AturanBisnisException;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class KeputusanPendaftaran
{
    public function alasanTidakBolehDiterima(Pendaftaran $pendaftaran): ?string
    {
        $kelas = $pendaftaran->kelas;

        if (! in_array($kelas->status, [StatusKelas::Dibuka, StatusKelas::Ditutup], true)) {
            return 'Keputusan hanya bisa diambil saat pendaftaran kelas dibuka atau ditutup (sebelum kelas berjalan).';
        }

        if ($kelas->sisaKursi() === 0) {
            return 'Kuota kelas sudah penuh.';
        }

        if ($pendaftaran->is_dtsen) {
            return null;
        }

        if ($kelas->status === StatusKelas::Ditutup) {
            return null;
        }

        if ($kelas->sisaKursi() > $kelas->sisaCadangan()) {
            return null;
        }

        return "Sisa {$kelas->sisaKursi()} kursi dicadangkan untuk peserta DTSEN selama pendaftaran masih dibuka.";
    }

    public function terima(Pendaftaran $pendaftaran, User $admin): void
    {
        DB::transaction(function () use ($pendaftaran, $admin) {
            $pendaftaran->kelas()->lockForUpdate()->first();

            $alasan = $this->alasanTidakBolehDiterima($pendaftaran);
            if ($alasan !== null) {
                throw new AturanBisnisException($alasan);
            }

            $pendaftaran->pindahStatus(StatusPendaftaran::Diterima, $admin);
        });
    }

    public function tolak(Pendaftaran $pendaftaran, User $admin, string $alasan): void
    {
        if (! in_array($pendaftaran->kelas->status, [StatusKelas::Dibuka, StatusKelas::Ditutup], true)) {
            throw new AturanBisnisException('Keputusan hanya bisa diambil sebelum kelas berjalan.');
        }

        $pendaftaran->alasan_penolakan = $alasan;
        $pendaftaran->pindahStatus(StatusPendaftaran::Ditolak, $admin, $alasan);
    }
}