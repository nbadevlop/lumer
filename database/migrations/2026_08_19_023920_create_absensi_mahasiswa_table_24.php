<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('absensi_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pertemuan_kuliah_id')->constrained('pertemuan_kuliah')->cascadeOnDelete();
            $table->string('nim', 30);
            $table->foreign('nim')->references('nim')->on('mahasiswa')->cascadeOnDelete();
            
            $table->enum('status_kehadiran', ['H', 'I', 'S', 'A']);
            $table->string('file_suket')->nullable(); // Untuk Surat Izin/Sakit
            $table->dateTime('waktu_absen')->nullable();
            $table->boolean('is_validated')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('absensi_mahasiswa'); }
};