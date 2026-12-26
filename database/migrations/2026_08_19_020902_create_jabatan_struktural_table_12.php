<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('jabatan_struktural', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('dosen')->cascadeOnDelete();
            $table->enum('nama_jabatan', ['Rektor', 'Dekan', 'Kaprodi']);
            $table->foreignId('fakultas_id')->nullable()->constrained('fakultas')->restrictOnDelete();
            $table->foreignId('prodi_id')->nullable()->constrained('program_studi')->restrictOnDelete();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('jabatan_struktural'); }
};