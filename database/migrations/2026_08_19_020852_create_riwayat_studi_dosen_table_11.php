<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('riwayat_studi_dosen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('dosen')->cascadeOnDelete();
            $table->enum('jenjang', ['S1', 'S2', 'S3', 'Prof']);
            $table->string('nama_kampus');
            $table->string('program_studi');
            $table->string('gelar_akademik');
            $table->year('tahun_lulus');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('riwayat_studi_dosen'); }
};