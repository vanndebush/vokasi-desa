<?php

namespace App\Models;

use App\Enums\StatusKegiatan;
use App\Enums\StatusPendaftaran;
use App\Models\Concerns\PunyaStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pendaftaran extends Model
{
    use PunyaStatus;

    protected $table = 'pendaftaran';

    protected $fillable = [
        'nomor', 'peserta_id', 'kelas_id', 'is_dtsen', 'status_kegiatan',
        'skor_prioritas', 'status', 'alasan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'is_dtsen' => 'boolean',
            'status_kegiatan' => StatusKegiatan::class,
            'status' => StatusPendaftaran::class,
        ];
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peserta_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(KelasPelatihan::class, 'kelas_id');
    }

    public function kehadiran(): HasMany
    {
        return $this->hasMany(Kehadiran::class);
    }

    public function hasil(): HasOne
    {
        return $this->hasOne(HasilPelatihan::class);
    }

    public function isNeet(): bool
    {
        return $this->status_kegiatan === StatusKegiatan::TidakKetiganya;
    }

    public static function nomorBerikutnya(): string
    {
        return sprintf('APP-%04d', (static::max('id') ?? 0) + 1);
    }
}