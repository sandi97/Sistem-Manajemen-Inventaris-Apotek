<?php

namespace Tests\Feature;

use App\Models\BatchObat;
use App\Models\KoreksiStok;
use App\Models\LokasiPenyimpanan;
use App\Models\Obat;
use App\Models\ObatKeluar;
use App\Models\ObatMasuk;
use App\Models\Pemasok;
use Database\Seeders\ApotekSeeder;
use Database\Seeders\MockDataSeeder;
use Database\Seeders\RoleAccountsSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MockDataSeederTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.foreign_key_constraints' => true,
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        $this->createSchema();
        $this->createStockAndLogTriggers();
    }

    protected function tearDown(): void
    {
        DB::purge('sqlite');

        parent::tearDown();
    }

    public function test_mock_data_seeder_populates_complete_pharmacy_data_and_is_idempotent(): void
    {
        $this->seed([
            ApotekSeeder::class,
            RoleAccountsSeeder::class,
            MockDataSeeder::class,
        ]);

        $this->assertSame(20, Obat::query()->count());
        $this->assertSame(7, LokasiPenyimpanan::query()->count());
        $this->assertSame(5, Pemasok::query()->count());
        $this->assertSame(25, BatchObat::query()->count());
        $this->assertSame(6, ObatMasuk::query()->count());
        $this->assertSame(8, ObatKeluar::query()->count());
        $this->assertSame(4, KoreksiStok::query()->count());

        $this->assertSame(
            24,
            BatchObat::query()->where('nomor_batch', 'B2611-A')->value('jumlah_stok')
        );
        $this->assertSame(
            80,
            BatchObat::query()->where('nomor_batch', 'B2608-A')->value('jumlah_stok')
        );
        $this->assertSame(
            5,
            BatchObat::query()->where('nomor_batch', 'B2618-A')->value('jumlah_stok')
        );
        $this->assertSame(
            6,
            BatchObat::query()->where('nomor_batch', 'B2616-A')->value('jumlah_stok')
        );

        $this->assertSame(0, BatchObat::query()->where('jumlah_stok', '<', 0)->count());
        $this->assertSame(
            1,
            KoreksiStok::query()->where('status', 'diajukan')->count()
        );
        $this->assertSame(
            1,
            KoreksiStok::query()->where('status', 'disetujui')->count()
        );
        $this->assertSame(
            2,
            KoreksiStok::query()->where('status', 'ditolak')->count()
        );

        $logCountBeforeReseed = DB::table('log_aktivitas')->count();
        $this->assertGreaterThan(0, $logCountBeforeReseed);

        // Re-running MockDataSeeder must not duplicate transactions or re-trigger stock changes.
        $this->seed(MockDataSeeder::class);

        $this->assertSame(20, Obat::query()->count());
        $this->assertSame(25, BatchObat::query()->count());
        $this->assertSame(6, ObatMasuk::query()->count());
        $this->assertSame(8, ObatKeluar::query()->count());
        $this->assertSame(4, KoreksiStok::query()->count());
        $this->assertSame(
            24,
            BatchObat::query()->where('nomor_batch', 'B2611-A')->value('jumlah_stok')
        );
        $this->assertSame($logCountBeforeReseed, DB::table('log_aktivitas')->count());
    }

    private function createStockAndLogTriggers(): void
    {
        DB::unprepared('CREATE TRIGGER test_masuk_stok AFTER INSERT ON detail_obat_masuk
            BEGIN UPDATE batch_obat SET jumlah_stok = jumlah_stok + NEW.jumlah WHERE id_batch = NEW.id_batch; END');
        DB::unprepared('CREATE TRIGGER test_keluar_stok AFTER INSERT ON detail_obat_keluar
            BEGIN UPDATE batch_obat SET jumlah_stok = jumlah_stok - NEW.jumlah WHERE id_batch = NEW.id_batch; END');
        DB::unprepared("CREATE TRIGGER test_log_masuk AFTER INSERT ON obat_masuk
            BEGIN INSERT INTO log_aktivitas (id_pengguna, tindakan, objek, hasil)
            VALUES (NEW.id_pengguna, 'INSERT', 'obat_masuk', 'berhasil'); END");
        DB::unprepared("CREATE TRIGGER test_log_keluar AFTER INSERT ON obat_keluar
            BEGIN INSERT INTO log_aktivitas (id_pengguna, tindakan, objek, hasil)
            VALUES (NEW.id_pengguna, 'INSERT', 'obat_keluar', 'berhasil'); END");
        DB::unprepared("CREATE TRIGGER test_koreksi_stok AFTER UPDATE ON koreksi_stok
            WHEN NEW.status = 'disetujui' AND OLD.status <> 'disetujui'
            BEGIN UPDATE batch_obat SET jumlah_stok = NEW.jumlah_baru WHERE id_batch = NEW.id_batch; END");
        DB::unprepared("CREATE TRIGGER test_log_koreksi_ajukan AFTER INSERT ON koreksi_stok
            BEGIN INSERT INTO log_aktivitas (id_pengguna, tindakan, objek, hasil)
            VALUES (NEW.diajukan_oleh, 'AJUKAN_KOREKSI', 'koreksi_stok', 'berhasil'); END");
        DB::unprepared("CREATE TRIGGER test_log_koreksi_putus AFTER UPDATE ON koreksi_stok
            BEGIN INSERT INTO log_aktivitas (id_pengguna, tindakan, objek, hasil)
            VALUES (NEW.disetujui_oleh, 'KOREKSI_' || upper(NEW.status), 'koreksi_stok', 'berhasil'); END");
    }

    private function createSchema(): void
    {
        Schema::create('peran', function (Blueprint $table) {
            $table->increments('id_peran');
            $table->string('nama_peran', 50);
            $table->string('keterangan')->nullable();
        });

        Schema::create('izin_akses', function (Blueprint $table) {
            $table->increments('id_izin');
            $table->unsignedInteger('id_peran');
            $table->string('objek', 50);
            $table->string('tindakan', 10);
            $table->string('catatan')->nullable();
        });

        Schema::create('pengujian_hak_akses', function (Blueprint $table) {
            $table->increments('id_uji');
            $table->string('akun_atau_peran', 50);
            $table->string('objek_pengujian', 50);
            $table->string('tindakan', 50);
            $table->string('hasil_diharapkan', 20);
            $table->string('hasil_aktual', 20);
            $table->string('status_pengujian', 20);
            $table->dateTime('tanggal_uji')->nullable();
        });

        Schema::create('pengguna', function (Blueprint $table) {
            $table->increments('id_pengguna');
            $table->string('nama_pengguna', 100);
            $table->string('username', 50)->unique();
            $table->string('password_hash');
            $table->string('salt')->nullable();
            $table->unsignedInteger('id_peran');
            $table->string('status_akun', 20);
            $table->dateTime('created_at')->nullable();
        });

        Schema::create('obat', function (Blueprint $table) {
            $table->increments('id_obat');
            $table->string('kode_obat', 20)->unique();
            $table->string('nama_obat', 100);
            $table->string('jenis_obat', 50)->nullable();
            $table->string('satuan', 20);
            $table->string('deskripsi', 255)->nullable();
            $table->decimal('harga_beli', 12, 2)->default(0);
            $table->decimal('harga_jual', 12, 2)->default(0);
            $table->integer('stok_minimum')->default(0);
        });

        Schema::create('pemasok', function (Blueprint $table) {
            $table->increments('id_pemasok');
            $table->string('nama_pemasok', 100);
            $table->string('alamat', 255)->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('email', 100)->nullable();
        });

        Schema::create('lokasi_penyimpanan', function (Blueprint $table) {
            $table->increments('id_lokasi');
            $table->string('kode_lokasi', 20)->unique();
            $table->string('nama_lokasi', 100);
            $table->string('keterangan', 150)->nullable();
        });

        Schema::create('batch_obat', function (Blueprint $table) {
            $table->increments('id_batch');
            $table->string('nomor_batch', 50);
            $table->unsignedInteger('id_obat');
            $table->date('tanggal_kedaluwarsa');
            $table->unsignedInteger('id_lokasi');
            $table->integer('jumlah_stok')->default(0);
            $table->unique(['nomor_batch', 'id_obat']);
        });

        Schema::create('obat_masuk', function (Blueprint $table) {
            $table->increments('id_masuk');
            $table->string('no_transaksi', 30)->unique();
            $table->dateTime('tanggal')->nullable();
            $table->unsignedInteger('id_pemasok');
            $table->unsignedInteger('id_pengguna');
        });

        Schema::create('detail_obat_masuk', function (Blueprint $table) {
            $table->increments('id_detail_masuk');
            $table->unsignedInteger('id_masuk');
            $table->unsignedInteger('id_batch');
            $table->integer('jumlah');
            $table->decimal('harga_beli', 12, 2);
        });

        Schema::create('obat_keluar', function (Blueprint $table) {
            $table->increments('id_keluar');
            $table->string('no_transaksi', 30)->unique();
            $table->dateTime('tanggal')->nullable();
            $table->string('tujuan_pengeluaran', 20)->default('penjualan');
            $table->unsignedInteger('id_pengguna');
        });

        Schema::create('detail_obat_keluar', function (Blueprint $table) {
            $table->increments('id_detail_keluar');
            $table->unsignedInteger('id_keluar');
            $table->unsignedInteger('id_batch');
            $table->integer('jumlah');
            $table->decimal('harga_jual', 12, 2)->nullable();
        });

        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->increments('id_log');
            $table->unsignedInteger('id_pengguna')->nullable();
            $table->timestamp('waktu')->useCurrent();
            $table->string('tindakan', 30);
            $table->string('objek', 50);
            $table->string('hasil', 20)->default('berhasil');
        });

        Schema::create('koreksi_stok', function (Blueprint $table) {
            $table->increments('id_koreksi');
            $table->unsignedInteger('id_batch');
            $table->integer('jumlah_baru');
            $table->string('alasan', 255);
            $table->unsignedInteger('diajukan_oleh');
            $table->dateTime('tgl_pengajuan')->nullable();
            $table->string('status', 20)->default('diajukan');
            $table->unsignedInteger('disetujui_oleh')->nullable();
            $table->dateTime('tgl_persetujuan')->nullable();
        });
    }
}
