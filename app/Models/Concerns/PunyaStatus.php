<?php

namespace App\Models\Concerns;

use App\Exceptions\AturanBisnisException;
use App\Models\RiwayatStatus;
use App\Models\User;
use BackedEnum;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait PunyaStatus
{
    public function riwayatStatus(): MorphMany
    {
        return $this->morphMany(RiwayatStatus::class, 'subjek')->latest('id');
    }

    public function pindahStatus(BackedEnum $tujuan, ?User $oleh, ?string $catatan = null): void
    {
        $asal = $this->status;

        if (! $asal->bolehMenjadi($tujuan)) {
            throw new AturanBisnisException(
                "Transisi status dari \"{$asal->label()}\" ke \"{$tujuan->label()}\" tidak diizinkan."
            );
        }

        $this->status = $tujuan;
        $this->save();

        $this->riwayatStatus()->create([
            'dari' => $asal->value,
            'ke' => $tujuan->value,
            'oleh_user_id' => $oleh?->id,
            'catatan' => $catatan,
        ]);
    }

    public function catatStatusAwal(?User $oleh, ?string $catatan = null): void
    {
        $this->riwayatStatus()->create([
            'dari' => null,
            'ke' => $this->status->value,
            'oleh_user_id' => $oleh?->id,
            'catatan' => $catatan,
        ]);
    }
}