<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('koreksi_stok', function (Blueprint $table) {
            $table->integer('id_koreksi')->autoIncrement();
            $table->integer('id_batch');
            $table->integer('jumlah_baru');
            $table->string('alasan', 255);
            $table->integer('diajukan_oleh');
            $table->dateTime('tgl_pengajuan')->nullable()->useCurrent();
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak'])->default('diajukan');
            $table->integer('disetujui_oleh')->nullable();
            $table->dateTime('tgl_persetujuan')->nullable();
            $table->foreign('id_batch')->references('id_batch')->on('batch_obat');
            $table->foreign('diajukan_oleh')->references('id_pengguna')->on('pengguna');
            $table->foreign('disetujui_oleh')->references('id_pengguna')->on('pengguna');
        });

        DB::statement('ALTER TABLE koreksi_stok ADD CONSTRAINT koreksi_stok_jumlah_baru_check CHECK (jumlah_baru >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('koreksi_stok');
    }
};
