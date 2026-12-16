<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_obat_masuk', function (Blueprint $table) {
            $table->integer('id_detail_masuk')->autoIncrement();
            $table->integer('id_masuk');
            $table->integer('id_batch');
            $table->integer('jumlah');
            $table->decimal('harga_beli', 12, 2);
            $table->foreign('id_masuk')->references('id_masuk')->on('obat_masuk');
            $table->foreign('id_batch')->references('id_batch')->on('batch_obat');
        });

        DB::statement('ALTER TABLE detail_obat_masuk ADD CONSTRAINT detail_obat_masuk_jumlah_check CHECK (jumlah > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_obat_masuk');
    }
};
