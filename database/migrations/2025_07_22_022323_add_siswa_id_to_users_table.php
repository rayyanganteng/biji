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
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom siswa_id yang bisa null (jika admin tidak punya siswa_id)
            // dan tambahkan foreign key constraint
            $table->foreignId('siswa_id')->nullable()->constrained('siswas')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus foreign key terlebih dahulu sebelum menghapus kolom
            $table->dropConstrainedForeignId('siswa_id');
            $table->dropColumn('siswa_id');
        });
    }
};