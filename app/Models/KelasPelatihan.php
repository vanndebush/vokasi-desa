<?php

namespace App\Models;

use App\Enums\StatusKelas;
use App\Enums\StatusPendaftaran;
use App\Models\Concerns\PunyaStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KelasPelatihan extends Model
{
    use PunyaStatus;

    protected $table = 'kelas_pelatihan';

    protected $fillable = [
        'nama', 'deskripsi', 'lokasi', 'instruktur_id', 'kuota',
        'tanggal_mulai', 'tanggal_selesai', 'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'status' => StatusKelas::class,
        ];
    }

    public function instruktur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instruktur_id');
    }

    public function pertemuan(): HasMany
    {
        return $this->hasMany(Pertemuan::class, 'kelas_id')->orderBy('tanggal')->orderBy('jam_mulai');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'kelas_id');
    }

    public function pesertaDiterima(): HasMany
    {
        return $this->pendaftaran()->whereIn('status', [
            StatusPendaftaran::Diterima, StatusPendaftaran::Lulus, StatusPendaftaran::TidakLulus,
        ]);
    }

    public function kursiCadangan(): int
    {
        return (int) ceil($this->kuota * config('vokasi.persen_afirmatif') / 100);
    }

    public function jumlahDiterima(): int
    {
        return $this->pesertaDiterima()->count();
    }

    public function jumlahDtsenDiterima(): int
    {
        return $this->pesertaDiterima()->where('is_dtsen', true)->count();
    }

    public function sisaKursi(): int
    {
        return max(0, $this->kuota - $this->jumlahDiterima());
    }

    public function sisaCadangan(): int
    {
        return max(0, $this->kursiCadangan() - $this->jumlahDtsenDiterima());
    }
}