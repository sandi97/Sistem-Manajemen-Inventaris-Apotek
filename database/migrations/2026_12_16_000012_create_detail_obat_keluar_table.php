<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_obat_keluar', function (Blueprint $table) {
            $table->integer('id_detail_keluar')->autoIncrement();
            $table->integer('id_keluar');
            $table->integer('id_batch');
            $table->integer('jumlah');
            $table->decimal('harga_jual', 12, 2)->nullable();
            $table->foreign('id_keluar')->references('id_keluar')->on('obat_keluar');
            $table->foreign('id_batch')->references('id_batch')->on('batch_obat');
        });

        DB::statement('ALTER TABLE detail_obat_keluar ADD CONSTRAINT detail_obat_keluar_jumlah_check CHECK (jumlah > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_obat_keluar');
    }
};
