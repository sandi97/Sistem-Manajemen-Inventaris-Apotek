<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("CREATE TRIGGER trg_masuk_stok AFTER INSERT ON detail_obat_masuk FOR EACH ROW UPDATE batch_obat SET jumlah_stok = jumlah_stok + NEW.jumlah WHERE id_batch = NEW.id_batch");
        DB::unprepared("CREATE TRIGGER trg_keluar_stok AFTER INSERT ON detail_obat_keluar FOR EACH ROW UPDATE batch_obat SET jumlah_stok = jumlah_stok - NEW.jumlah WHERE id_batch = NEW.id_batch");
        DB::unprepared("CREATE TRIGGER trg_koreksi_disetujui AFTER UPDATE ON koreksi_stok FOR EACH ROW UPDATE batch_obat SET jumlah_stok = NEW.jumlah_baru WHERE id_batch = NEW.id_batch AND NEW.status = 'disetujui' AND OLD.status <> 'disetujui'");
        DB::unprepared("CREATE TRIGGER trg_log_masuk AFTER INSERT ON obat_masuk FOR EACH ROW INSERT INTO log_aktivitas (id_pengguna, tindakan, objek, hasil) VALUES (NEW.id_pengguna, 'INSERT', 'obat_masuk', 'berhasil')");
        DB::unprepared("CREATE TRIGGER trg_log_keluar AFTER INSERT ON obat_keluar FOR EACH ROW INSERT INTO log_aktivitas (id_pengguna, tindakan, objek, hasil) VALUES (NEW.id_pengguna, 'INSERT', 'obat_keluar', 'berhasil')");
        DB::unprepared("CREATE TRIGGER trg_log_koreksi_ajukan AFTER INSERT ON koreksi_stok FOR EACH ROW INSERT INTO log_aktivitas (id_pengguna, tindakan, objek, hasil) VALUES (NEW.diajukan_oleh, 'AJUKAN_KOREKSI', 'koreksi_stok', 'berhasil')");
        DB::unprepared("CREATE TRIGGER trg_log_koreksi_putus AFTER UPDATE ON koreksi_stok FOR EACH ROW INSERT INTO log_aktivitas (id_pengguna, tindakan, objek, hasil) VALUES (NEW.disetujui_oleh, CONCAT('KOREKSI_', UPPER(NEW.status)), 'koreksi_stok', 'berhasil')");
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_log_koreksi_putus');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_log_koreksi_ajukan');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_log_keluar');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_log_masuk');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_koreksi_disetujui');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_keluar_stok');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_masuk_stok');
    }
};
