<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batch_obat', function (Blueprint $table) {
            $table->integer('id_batch')->autoIncrement();
            $table->string('nomor_batch', 50);
            $table->integer('id_obat');
            $table->date('tanggal_kedaluwarsa');
            $table->integer('id_lokasi');
            $table->integer('jumlah_stok')->default(0);
            $table->unique(['nomor_batch', 'id_obat']);
            $table->foreign('id_obat')->references('id_obat')->on('obat');
            $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi_penyimpanan');
        });

        DB::statement('ALTER TABLE batch_obat ADD CONSTRAINT batch_obat_jumlah_stok_check CHECK (jumlah_stok >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('batch_obat');
    }
};
