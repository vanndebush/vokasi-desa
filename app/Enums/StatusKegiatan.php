<?php

namespace App\Enums;

enum StatusKegiatan: string
{
    case Bekerja = 'bekerja';
    case Sekolah = 'sekolah';
    case Pelatihan = 'pelatihan';
    case TidakKetiganya = 'tidak_ketiganya';

    public function label(): string
    {
        return match ($this) {
            self::Bekerja => 'Sedang bekerja',
            self::Sekolah => 'Sedang sekolah / kuliah',
            self::Pelatihan => 'Sedang mengikuti pelatihan lain',
            self::TidakKetiganya => 'Tidak bekerja, tidak sekolah, tidak pelatihan',
        };
    }
}