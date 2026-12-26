<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // STEP 1: Hapus foreign key lama dan Rename Kolom Ruang
        Schema::table('jadwal_kuliah', function (Blueprint $table) {
            $table->dropForeign(['ruang_kuliah_id']); // Hapus relasi FK lama
            $table->renameColumn('ruang_kuliah_id', 'ruang_id'); // Rename kolom
        });

        // STEP 2: Tambahkan kolom baru dan hubungkan kembali relasi Ruang
        Schema::table('jadwal_kuliah', function (Blueprint $table) {
            // Relasikan kembali ruang_id ke tabel ruang_kuliah
            $table->foreign('ruang_id')->references('id')->on('ruang_kuliah')->restrictOnDelete();
            
            // Tambahkan kolom prodi dan kelas
            $table->foreignId('prodi_id')->after('periode_akademik_id')->constrained('program_studi')->restrictOnDelete();
            $table->foreignId('kelas_id')->after('dosen_pengajar_id')->constrained('kelas')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_kuliah', function (Blueprint $table) {
            // Kembalikan ke kondisi semula jika di-rollback
            $table->dropForeign(['prodi_id']);
            $table->dropForeign(['kelas_id']);
            $table->dropColumn(['prodi_id', 'kelas_id']);

            $table->dropForeign(['ruang_id']);
            $table->renameColumn('ruang_id', 'ruang_kuliah_id');
            $table->foreign('ruang_kuliah_id')->references('id')->on('ruang_kuliah')->restrictOnDelete();
        });
    }
};