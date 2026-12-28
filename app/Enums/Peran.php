<?php

namespace App\Enums;

enum Peran: string
{
    case Admin = 'admin';
    case Instruktur = 'instruktur';
    case Peserta = 'peserta';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}