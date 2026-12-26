<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->string('nim', 30)->primary();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('prodi_id')->constrained('program_studi')->restrictOnDelete();
            $table->foreignId('perwalian_id')->constrained('kelas_perwalian')->restrictOnDelete();
            
            $table->string('kode_unik', 50)->unique();
            $table->string('nama_lengkap')->index();
            $table->string('foto_profil')->nullable();
            $table->enum('jalur_masuk', ['Reguler', 'Transfer']);
            $table->enum('status_konversi', ['Selesai', 'Belum']);
            $table->integer('semester_berjalan')->default(1);
            $table->float('ipk_terakhir')->default(0);
            $table->integer('total_sks_lulus')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('mahasiswa'); }
};