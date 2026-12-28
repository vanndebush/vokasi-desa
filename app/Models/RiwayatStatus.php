<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';

    public const UPDATED_AT = null;

    protected $fillable = ['dari', 'ke', 'oleh_user_id', 'catatan'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function subjek(): MorphTo
    {
        return $this->morphTo();
    }

    public function oleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'oleh_user_id');
    }

    public function namaPelaku(): string
    {
        return $this->oleh?->name ?? 'Sistem';
    }
}