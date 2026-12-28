<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('nomor', 20)->unique();
            $table->foreignId('peserta_id')->constrained('users');
            $table->foreignId('kelas_id')->constrained('kelas_pelatihan');
            $table->boolean('is_dtsen');
            $table->string('status_kegiatan', 20);
            $table->unsignedTinyInteger('skor_prioritas');
            $table->string('status', 20)->default('menunggu');
            $table->string('alasan_penolakan')->nullable();
            $table->timestamps();

            $table->unique(['peserta_id', 'kelas_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};