<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 30);
            $table->foreign('nim')->references('nim')->on('mahasiswa')->restrictOnDelete();
            $table->foreignId('periode_akademik_id')->constrained('periode_akademik')->restrictOnDelete();
            $table->integer('semester_ke');
            $table->enum('status_approval', ['Pending', 'Disetujui', 'Ditolak'])->default('Pending');
            $table->text('catatan_revisi')->nullable();
            $table->dateTime('tgl_pengajuan')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('krs'); }
};