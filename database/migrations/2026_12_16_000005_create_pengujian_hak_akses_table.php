<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengujian_hak_akses', function (Blueprint $table) {
            $table->integer('id_uji')->autoIncrement();
            $table->string('akun_atau_peran', 50);
            $table->string('objek_pengujian', 50);
            $table->string('tindakan', 30);
            $table->enum('hasil_diharapkan', ['diizinkan', 'ditolak']);
            $table->enum('hasil_aktual', ['diizinkan', 'ditolak'])->nullable();
            $table->enum('status_pengujian', ['belum diuji', 'sesuai', 'tidak sesuai'])->default('belum diuji');
            $table->dateTime('tanggal_uji')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengujian_hak_akses');
    }
};
