<?php

namespace App\Enums;

enum StatusKelas: string
{
    case Draft = 'draft';
    case Dibuka = 'dibuka';
    case Ditutup = 'ditutup';
    case Berjalan = 'berjalan';
    case Selesai = 'selesai';

    public function bolehMenjadi(self $tujuan): bool
    {
        return match ($this) {
            self::Draft => $tujuan === self::Dibuka,
            self::Dibuka => $tujuan === self::Ditutup,
            self::Ditutup => $tujuan === self::Berjalan,
            self::Berjalan => $tujuan === self::Selesai,
            self::Selesai => false,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Dibuka => 'Pendaftaran dibuka',
            self::Ditutup => 'Pendaftaran ditutup',
            self::Berjalan => 'Berjalan',
            self::Selesai => 'Selesai',
        };
    }

    public function warna(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Dibuka => 'green',
            self::Ditutup => 'amber',
            self::Berjalan => 'blue',
            self::Selesai => 'purple',
        };
    }
}