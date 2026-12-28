<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pertemuan extends Model
{
    protected $table = 'pertemuan';

    protected $fillable = ['kelas_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'topik'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(KelasPelatihan::class, 'kelas_id');
    }

    public function kehadiran(): HasMany
    {
        return $this->hasMany(Kehadiran::class);
    }

    public function sudahLewat(): bool
    {
        return $this->tanggal->lte(today());
    }

    public function jam(): string
    {
        return substr($this->jam_mulai, 0, 5).'–'.substr($this->jam_selesai, 0, 5);
    }
}