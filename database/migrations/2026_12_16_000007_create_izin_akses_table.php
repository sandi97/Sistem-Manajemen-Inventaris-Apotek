<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('izin_akses', function (Blueprint $table) {
            $table->integer('id_izin')->autoIncrement();
            $table->integer('id_peran');
            $table->string('objek', 50);
            $table->enum('tindakan', ['SELECT', 'INSERT', 'UPDATE', 'DELETE', 'ALL']);
            $table->string('catatan', 150)->nullable();
            $table->foreign('id_peran')->references('id_peran')->on('peran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('izin_akses');
    }
};
