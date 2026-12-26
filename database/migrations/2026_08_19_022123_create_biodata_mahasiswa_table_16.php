<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('biodata_mahasiswa', function (Blueprint $table) {
            $table->id();
            // FK manual karena mereferensi tipe data string
            $table->string('nim', 30)->unique(); 
            $table->foreign('nim')->references('nim')->on('mahasiswa')->cascadeOnDelete();
            
            $table->string('nik_ktp', 20)->unique();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('agama', 30);
            $table->string('no_hp', 20);
            $table->text('alamat_lengkap');
            $table->string('nama_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('pekerjaan_orangtua')->nullable();
            $table->string('penghasilan_orangtua')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('biodata_mahasiswa'); }
};