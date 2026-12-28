<?php

namespace App\Models;

use App\Enums\Peran;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'peran'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'peran' => Peran::class,
        ];
    }

    public function punyaPeran(Peran $peran): bool
    {
        return $this->peran === $peran;
    }

    public function profil(): HasOne
    {
        return $this->hasOne(ProfilPeserta::class);
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'peserta_id');
    }

    public function kelasDiampu(): HasMany
    {
        return $this->hasMany(KelasPelatihan::class, 'instruktur_id');
    }
}