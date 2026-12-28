<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilPelatihan extends Model
{
    protected $table = 'hasil_pelatihan';

    protected $fillable = [
        'pendaftaran_id', 'nilai_tugas', 'nilai_praktik',
        'nilai_akhir', 'persentase_hadir', 'nomor_sertifikat',
    ];

    protected function casts(): array
    {
        return [
            'nilai_tugas' => 'integer',
            'nilai_praktik' => 'integer',
            'nilai_akhir' => 'float',
            'persentase_hadir' => 'float',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function nilaiLengkap(): bool
    {
        return $this->nilai_tugas !== null && $this->nilai_praktik !== null;
    }
}