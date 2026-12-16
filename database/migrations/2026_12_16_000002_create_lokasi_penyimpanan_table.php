<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi_penyimpanan', function (Blueprint $table) {
            $table->integer('id_lokasi')->autoIncrement();
            $table->string('kode_lokasi', 20)->unique();
            $table->string('nama_lokasi', 100);
            $table->string('keterangan', 150)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi_penyimpanan');
    }
};
