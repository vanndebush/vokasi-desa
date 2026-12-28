<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_pelatihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->unique()->constrained('pendaftaran')->cascadeOnDelete();
            $table->unsignedTinyInteger('nilai_tugas')->nullable();
            $table->unsignedTinyInteger('nilai_praktik')->nullable();
            $table->decimal('nilai_akhir', 5, 2)->nullable();
            $table->decimal('persentase_hadir', 5, 2)->nullable();
            $table->string('nomor_sertifikat', 30)->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_pelatihan');
    }
};