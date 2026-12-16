<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obat_masuk', function (Blueprint $table) {
            $table->integer('id_masuk')->autoIncrement();
            $table->string('no_transaksi', 30)->unique();
            $table->dateTime('tanggal')->nullable()->useCurrent();
            $table->integer('id_pemasok');
            $table->integer('id_pengguna');
            $table->foreign('id_pemasok')->references('id_pemasok')->on('pemasok');
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obat_masuk');
    }
};
