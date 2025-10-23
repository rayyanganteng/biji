<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans')->onDelete('cascade');
            $table->integer('nilai'); // Nilai angka
            $table->string('semester'); // Contoh: Ganjil, Genap
            $table->string('tahun_ajaran'); // Contoh: 2023/2024
            $table->timestamps();

            $table->unique(['siswa_id', 'mata_pelajaran_id', 'semester', 'tahun_ajaran'], 'unique_nilai_per_periode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};