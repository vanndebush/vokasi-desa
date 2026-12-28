<?php

namespace App\Enums;

enum StatusPendaftaran: string
{
    case Menunggu = 'menunggu';
    case Diterima = 'diterima';
    case Ditolak = 'ditolak';
    case Lulus = 'lulus';
    case TidakLulus = 'tidak_lulus';

    public function bolehMenjadi(self $tujuan): bool
    {
        return match ($this) {
            self::Menunggu => in_array($tujuan, [self::Diterima, self::Ditolak], true),
            self::Diterima => in_array($tujuan, [self::Lulus, self::TidakLulus], true),
            self::Ditolak, self::Lulus, self::TidakLulus => false,
        };
    }

    public function aktif(): bool
    {
        return in_array($this, [self::Menunggu, self::Diterima], true);
    }

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu keputusan',
            self::Diterima => 'Diterima',
            self::Ditolak => 'Ditolak',
            self::Lulus => 'Lulus',
            self::TidakLulus => 'Tidak lulus',
        };
    }

    public function warna(): string
    {
        return match ($this) {
            self::Menunggu => 'amber',
            self::Diterima => 'blue',
            self::Ditolak => 'red',
            self::Lulus => 'green',
            self::TidakLulus => 'gray',
        };
    }
}