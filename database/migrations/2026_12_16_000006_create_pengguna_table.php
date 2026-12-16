<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->integer('id_pengguna')->autoIncrement();
            $table->string('nama_pengguna', 100);
            $table->string('username', 50)->unique();
            $table->string('password_hash', 255);
            $table->char('salt', 32)->nullable();
            $table->integer('id_peran');
            $table->enum('status_akun', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('id_peran')->references('id_peran')->on('peran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
