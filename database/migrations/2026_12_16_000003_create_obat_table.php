<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obat', function (Blueprint $table) {
            $table->integer('id_obat')->autoIncrement();
            $table->string('kode_obat', 20)->unique();
            $table->string('nama_obat', 100);
            $table->string('jenis_obat', 50)->nullable();
            $table->string('satuan', 20);
            $table->string('deskripsi', 255)->nullable();
            $table->decimal('harga_beli', 12, 2)->default(0.00);
            $table->decimal('harga_jual', 12, 2)->default(0.00);
            $table->integer('stok_minimum')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obat');
    }
};
