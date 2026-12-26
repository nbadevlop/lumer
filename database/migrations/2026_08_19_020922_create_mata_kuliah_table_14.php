<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('mata_kuliah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prodi_id')->constrained('program_studi')->restrictOnDelete();
            // Matkul prasyarat memanggil dirinya sendiri (Self-Referencing)
            $table->foreignId('matkul_prasyarat_id')->nullable()->constrained('mata_kuliah')->nullOnDelete();
            $table->string('kode_matkul', 20)->unique();
            $table->string('nama_matkul')->index();
            $table->integer('sks');
            $table->integer('semester_paket');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('mata_kuliah'); }
};