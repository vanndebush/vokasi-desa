<?php

namespace App\Enums;

enum StatusKehadiran: string
{
    case Hadir = 'hadir';
    case Izin = 'izin';
    case Sakit = 'sakit';
    case Alpa = 'alpa';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function warna(): string
    {
        return match ($this) {
            self::Hadir => 'green',
            self::Izin => 'blue',
            self::Sakit => 'amber',
            self::Alpa => 'red',
        };
    }
}