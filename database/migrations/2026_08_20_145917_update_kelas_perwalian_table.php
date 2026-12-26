<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelas_perwalian', function (Blueprint $table) {
            // 1. Hapus Foreign Key constraint prodi_id agar tidak error saat didrop
            $table->dropForeign(['prodi_id']);
            
            // 2. Hapus kolom yang sudah diwakili oleh tabel 'kelas'
            $table->dropColumn(['prodi_id', 'nama_kelas', 'tahun_angkatan']);
            
            // 3. Tambahkan Foreign Key baru yang mengarah ke tabel 'kelas'
            $table->foreignId('kelas_id')->after('id')->constrained('kelas')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('kelas_perwalian', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
            $table->dropColumn('kelas_id');
            
            // Mengembalikan ke kondisi semula jika di-rollback
            $table->foreignId('prodi_id')->after('id')->constrained('program_studi')->restrictOnDelete();
            $table->string('nama_kelas', 50)->after('dosen_wali_id');
            $table->year('tahun_angkatan')->after('nama_kelas');
        });
    }
};