<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_pelatihan', function (Blueprint $table) {
            $table->renameColumn('nomor_sertifikat', 'nomor_bukti');
        });
    }

    public function down(): void
    {
        Schema::table('hasil_pelatihan', function (Blueprint $table) {
            $table->renameColumn('nomor_bukti', 'nomor_sertifikat');
        });
    }
};