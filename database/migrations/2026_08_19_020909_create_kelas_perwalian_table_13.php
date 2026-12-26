<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('kelas_perwalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prodi_id')->constrained('program_studi')->restrictOnDelete();
            $table->foreignId('dosen_wali_id')->constrained('dosen')->restrictOnDelete();
            $table->string('nama_kelas', 50); // ex: Kelas A
            $table->year('tahun_angkatan');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('kelas_perwalian'); }
};