<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tu_fakultas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('fakultas_id')->constrained('fakultas')->cascadeOnDelete();
            $table->string('nama_lengkap');
            $table->string('nip', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { 
        Schema::dropIfExists('tu_fakultas'); 
    }
};