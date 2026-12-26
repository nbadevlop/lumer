<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('krs_khs_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('krs_id')->constrained('krs')->cascadeOnDelete();
            $table->foreignId('jadwal_kuliah_id')->constrained('jadwal_kuliah')->restrictOnDelete();
            $table->float('nilai_angka')->nullable();
            $table->string('nilai_huruf', 2)->nullable();
            $table->float('bobot_nilai')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('krs_khs_detail'); }
};