<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obat_keluar', function (Blueprint $table) {
            $table->integer('id_keluar')->autoIncrement();
            $table->string('no_transaksi', 30)->unique();
            $table->dateTime('tanggal')->nullable()->useCurrent();
            $table->enum('tujuan_pengeluaran', ['penjualan', 'rusak', 'kedaluwarsa', 'lainnya'])->default('penjualan');
            $table->integer('id_pengguna')->comment('petugas');
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obat_keluar');
    }
};
