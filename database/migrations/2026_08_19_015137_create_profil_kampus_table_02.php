<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('profil_kampus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kampus');
            $table->text('alamat');
            $table->string('logo_path')->nullable();
            $table->string('website')->nullable();
            $table->string('email_kampus')->nullable();
            $table->string('sk_pendirian')->nullable();
            $table->string('nama_rektor_aktif')->nullable();
            $table->string('nip_rektor_aktif')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('profil_kampus'); }
};