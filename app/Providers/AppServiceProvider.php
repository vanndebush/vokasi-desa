<?php

namespace App\Providers;

use App\Models\KelasPelatihan;
use App\Models\Pendaftaran;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Relation::enforceMorphMap([
            'kelas' => KelasPelatihan::class,
            'pendaftaran' => Pendaftaran::class,
        ]);
    }
}