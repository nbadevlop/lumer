<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('skala_sks', function (Blueprint $table) {
            $table->id();
            $table->float('ips_min'); // Misal: 3.00
            $table->float('ips_max'); // Misal: 4.00
            $table->integer('max_sks'); // Misal: 24
            $table->timestamps();
        });
    }

    public function down(): void { 
        Schema::dropIfExists('skala_sks'); 
    }
};