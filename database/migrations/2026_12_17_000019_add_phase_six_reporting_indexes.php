<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obat_masuk', function (Blueprint $table) {
            $table->index('tanggal', 'obat_masuk_tanggal_index');
            $table->index(['id_pengguna', 'tanggal'], 'obat_masuk_user_tanggal_index');
        });

        Schema::table('obat_keluar', function (Blueprint $table) {
            $table->index('tanggal', 'obat_keluar_tanggal_index');
            $table->index(['id_pengguna', 'tanggal'], 'obat_keluar_user_tanggal_index');
        });

        Schema::table('koreksi_stok', function (Blueprint $table) {
            $table->index('tgl_pengajuan', 'koreksi_stok_tgl_index');
            $table->index(['diajukan_oleh', 'tgl_pengajuan'], 'koreksi_stok_user_tgl_index');
            $table->index(['status', 'tgl_pengajuan'], 'koreksi_stok_status_tgl_index');
        });

        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->index('waktu', 'log_aktivitas_waktu_index');
        });

        Schema::table('batch_obat', function (Blueprint $table) {
            $table->index('tanggal_kedaluwarsa', 'batch_obat_kedaluwarsa_index');
        });
    }

    public function down(): void
    {
        Schema::table('batch_obat', function (Blueprint $table) {
            $table->dropIndex('batch_obat_kedaluwarsa_index');
        });

        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->dropIndex('log_aktivitas_waktu_index');
        });

        Schema::table('koreksi_stok', function (Blueprint $table) {
            $table->dropIndex('koreksi_stok_tgl_index');
            $table->dropIndex('koreksi_stok_user_tgl_index');
            $table->dropIndex('koreksi_stok_status_tgl_index');
        });

        Schema::table('obat_keluar', function (Blueprint $table) {
            $table->dropIndex('obat_keluar_tanggal_index');
            $table->dropIndex('obat_keluar_user_tanggal_index');
        });

        Schema::table('obat_masuk', function (Blueprint $table) {
            $table->dropIndex('obat_masuk_tanggal_index');
            $table->dropIndex('obat_masuk_user_tanggal_index');
        });
    }
};
