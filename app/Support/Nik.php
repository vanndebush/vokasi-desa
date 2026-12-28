<?php

namespace App\Support;

use Carbon\CarbonInterface;

class Nik
{
    public function __construct(private string $nik)
    {
    }

    public function formatValid(): bool
    {
        return (bool) preg_match('/^\d{16}$/', $this->nik);
    }

    public function kodeWilayah(): string
    {
        return substr($this->nik, 0, 6);
    }

    public function jenisKelamin(): string
    {
        return (int) substr($this->nik, 6, 2) > 40 ? 'P' : 'L';
    }

    public function cocokDenganTanggalLahir(CarbonInterface $tanggalLahir): bool
    {
        if (! $this->formatValid()) {
            return false;
        }

        $hari = (int) substr($this->nik, 6, 2);
        if ($hari > 40) {
            $hari -= 40;
        }
        $bulan = (int) substr($this->nik, 8, 2);
        $tahun2digit = substr($this->nik, 10, 2);

        return $hari === $tanggalLahir->day
            && $bulan === $tanggalLahir->month
            && $tahun2digit === $tanggalLahir->format('y');
    }
}