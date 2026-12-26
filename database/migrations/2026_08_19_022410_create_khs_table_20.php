<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('khs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('krs_id')->unique()->constrained('krs')->cascadeOnDelete();
            $table->integer('total_sks_diambil')->default(0);
            $table->integer('total_sks_lulus')->default(0);
            $table->float('ips_semester')->nullable();
            $table->float('ipk_kumulatif')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('khs'); }
};