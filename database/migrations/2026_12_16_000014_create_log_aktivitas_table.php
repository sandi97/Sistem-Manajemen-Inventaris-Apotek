<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->integer('id_log')->autoIncrement();
            $table->integer('id_pengguna')->nullable();
            $table->timestamp('waktu')->useCurrent();
            $table->string('tindakan', 30);
            $table->string('objek', 50);
            $table->enum('hasil', ['berhasil', 'ditolak'])->default('berhasil');
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
