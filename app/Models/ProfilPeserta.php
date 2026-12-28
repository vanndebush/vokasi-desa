<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfilPeserta extends Model
{
    protected $table = 'profil_peserta';

    protected $fillable = ['user_id', 'nik', 'tanggal_lahir', 'jenis_kelamin', 'no_hp'];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}