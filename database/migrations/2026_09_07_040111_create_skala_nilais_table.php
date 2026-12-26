<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('skala_nilai', function (Blueprint $table) {
            $table->id();
            $table->string('nilai_huruf', 2)->unique(); // A, B, C, D, E
            $table->float('bobot'); // 4.0, 3.0, dst.
            $table->float('batas_bawah'); // Misal: 80
            $table->float('batas_atas'); // Misal: 100
            $table->boolean('status')->default(true); // Aktif/Non-aktif
            $table->timestamps();
        });
    }

    public function down(): void { 
        Schema::dropIfExists('skala_nilai'); 
    }
};