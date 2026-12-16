<?php

namespace Tests\Feature;

use App\Models\BatchObat;
use App\Models\KoreksiStok;
use App\Models\LokasiPenyimpanan;
use App\Models\Obat;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Services\CreateObatMasuk;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TransactionFlowTest extends TestCase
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

    public function test_receipt_adds_stock_once_and_replaying_its_number_is_idempotent(): void
    {
        $warehouse = $this->createUser('gudang', [
            ['obat_masuk', 'INSERT'],
            ['detail_obat_masuk', 'INSERT'],
            ['batch_obat', 'INSERT'],
            ['obat', 'SELECT'],
            ['pemasok', 'SELECT'],
            ['lokasi_penyimpanan', 'SELECT'],
        ]);
        $medicine = $this->createMedicine();
        $supplier = $this->createSupplier();
        $location = $this->createLocation();
        $data = [
            'no_transaksi' => 'IN-20261217-AAAAAAAAAAAAAAAA',
            'id_pemasok' => $supplier->id_pemasok,
            'items' => [[
                'id_obat' => $medicine->id_obat,
                'nomor_batch' => 'IN-BATCH-01',
                'tanggal_kedaluwarsa' => now()->addYear()->toDateString(),
                'id_lokasi' => $location->id_lokasi,
                'jumlah' => 4,
                'harga_beli' => '3200.00',
            ]],
        ];

        $this->actingAs($warehouse)
            ->post(route('backend.obat-masuk.store'), $data)
            ->assertSessionHasNoErrors();

        $batch = BatchObat::query()->where('nomor_batch', 'IN-BATCH-01')->firstOrFail();
        $this->assertSame(4, $batch->jumlah_stok);
        $this->assertSame(1, DB::table('log_aktivitas')->count());

        $this->post(route('backend.obat-masuk.store'), $data)
            ->assertSessionHasNoErrors();

        $this->assertSame(4, $batch->fresh()->jumlah_stok);
        $this->assertSame(1, DB::table('obat_masuk')->count());
        $this->assertSame(1, DB::table('log_aktivitas')->count());
    }

    public function test_sales_decrement_stock_once_and_receipt_uses_historical_sale_price_only(): void
    {
        $cashier = $this->createUser('kasir', [
            ['obat', 'SELECT'],
            ['obat_keluar', 'INSERT'],
            ['detail_obat_keluar', 'INSERT'],
        ]);
        $medicine = $this->createMedicine();
        $otherMedicine = $this->createMedicine('TEST-002', 'Obat Kedua');
        $otherMedicine->update(['harga_jual' => '9000.00']);
        $location = $this->createLocation();
        $batch = $this->createBatch($medicine, $location, 'SALE-BATCH', 10);
        $otherBatch = $this->createBatch($otherMedicine, $location, 'SALE-BATCH-02', 5);
        $data = [
            'no_transaksi' => 'OUT-20261217-BBBBBBBBBBBBBBBB',
            'items' => [
                [
                    'id_obat' => $medicine->id_obat,
                    'id_batch' => $batch->id_batch,
                    'jumlah' => 2,
                ],
                [
                    'id_obat' => $otherMedicine->id_obat,
                    'id_batch' => $otherBatch->id_batch,
                    'jumlah' => 1,
                ],
            ],
        ];

        $this->actingAs($cashier)
            ->post(route('backend.obat-keluar.store'), $data)
            ->assertSessionHasNoErrors();

        $this->assertSame(8, $batch->fresh()->jumlah_stok);
        $this->assertSame(4, $otherBatch->fresh()->jumlah_stok);
        $this->assertDatabaseHas('detail_obat_keluar', [
            'jumlah' => 2,
            'harga_jual' => '4500.00',
        ]);
        $this->assertDatabaseHas('detail_obat_keluar', [
            'jumlah' => 1,
            'harga_jual' => '9000.00',
        ]);
        $this->assertSame(1, DB::table('log_aktivitas')->count());

        $transaction = DB::table('obat_keluar')->first();
        $medicine->update(['harga_jual' => '8000.00']);
        $otherMedicine->update(['harga_jual' => '12000.00']);

        $this->get(route('backend.obat-keluar.receipt', $transaction->id_keluar))
            ->assertOk()
            ->assertSee('9.000,00')
            ->assertSee('18.000,00')
            ->assertDontSee('3.000,00');

        $this->post(route('backend.obat-keluar.store'), $data)
            ->assertSessionHasNoErrors();

        $this->assertSame(8, $batch->fresh()->jumlah_stok);
        $this->assertSame(4, $otherBatch->fresh()->jumlah_stok);
        $this->assertSame(1, DB::table('obat_keluar')->count());
        $this->assertSame(1, DB::table('log_aktivitas')->count());
    }

    public function test_sale_rejects_mismatched_batch_and_insufficient_stock_without_side_effects(): void
    {
        $cashier = $this->createUser('kasir', [
            ['obat', 'SELECT'],
            ['obat_keluar', 'INSERT'],
            ['detail_obat_keluar', 'INSERT'],
        ]);
        $medicine = $this->createMedicine();
        $otherMedicine = $this->createMedicine('TEST-002', 'Obat Kedua');
        $location = $this->createLocation();
        $batch = $this->createBatch($medicine, $location, 'SAFE-BATCH', 4);
        $this->actingAs($cashier);

        $this->from(route('backend.pos'))
            ->post(route('backend.obat-keluar.store'), [
                'no_transaksi' => 'OUT-20261217-CCCCCCCCCCCCCCCC',
                'items' => [[
                    'id_obat' => $otherMedicine->id_obat,
                    'id_batch' => $batch->id_batch,
                    'jumlah' => 1,
                ]],
            ])
            ->assertRedirect(route('backend.pos'))
            ->assertSessionHasErrors('items');

        $this->from(route('backend.pos'))
            ->post(route('backend.obat-keluar.store'), [
                'no_transaksi' => 'OUT-20261217-DDDDDDDDDDDDDDDD',
                'items' => [[
                    'id_obat' => $medicine->id_obat,
                    'id_batch' => $batch->id_batch,
                    'jumlah' => 5,
                ]],
            ])
            ->assertRedirect(route('backend.pos'))
            ->assertSessionHasErrors('items');

        $this->assertSame(4, $batch->fresh()->jumlah_stok);
        $this->assertSame(0, DB::table('obat_keluar')->count());
        $this->assertSame(0, DB::table('log_aktivitas')->count());
    }

    public function test_failed_receipt_rolls_back_header_batch_detail_stock_and_trigger_log(): void
    {
        $warehouse = $this->createUser('gudang', [
            ['obat_masuk', 'INSERT'],
            ['detail_obat_masuk', 'INSERT'],
            ['batch_obat', 'INSERT'],
            ['obat', 'SELECT'],
            ['pemasok', 'SELECT'],
            ['lokasi_penyimpanan', 'SELECT'],
        ]);
        $medicine = $this->createMedicine();
        $supplier = $this->createSupplier();
        $location = $this->createLocation();
        $existingBatch = $this->createBatch($medicine, $location, 'A-EXISTING', 10);

        DB::unprepared("CREATE TRIGGER fail_second_receipt_item BEFORE INSERT ON detail_obat_masuk
            WHEN NEW.id_batch = 2 BEGIN SELECT RAISE(ABORT, 'forced test failure'); END");

        try {
            app(CreateObatMasuk::class)->execute($warehouse, [
                'no_transaksi' => 'IN-20261217-EEEEEEEEEEEEEEEE',
                'id_pemasok' => $supplier->id_pemasok,
                'items' => [
                    [
                        'id_obat' => $medicine->id_obat,
                        'nomor_batch' => 'A-EXISTING',
                        'tanggal_kedaluwarsa' => now()->addYear()->toDateString(),
                        'id_lokasi' => $location->id_lokasi,
                        'jumlah' => 3,
                        'harga_beli' => '3200.00',
                    ],
                    [
                        'id_obat' => $medicine->id_obat,
                        'nomor_batch' => 'Z-NEW',
                        'tanggal_kedaluwarsa' => now()->addYear()->toDateString(),
                        'id_lokasi' => $location->id_lokasi,
                        'jumlah' => 2,
                        'harga_beli' => '3200.00',
                    ],
                ],
            ]);
            $this->fail('The simulated database failure should have been raised.');
        } catch (QueryException) {
            $this->assertSame(10, $existingBatch->fresh()->jumlah_stok);
            $this->assertSame(1, DB::table('batch_obat')->count());
            $this->assertSame(0, DB::table('obat_masuk')->count());
            $this->assertSame(0, DB::table('detail_obat_masuk')->count());
            $this->assertSame(0, DB::table('log_aktivitas')->count());
        }
    }

    public function test_approved_correction_updates_stock_once_and_rejects_later_decisions(): void
    {
        $warehouse = $this->createUser('gudang', [['koreksi_stok', 'INSERT']]);
        $pharmacist = $this->createUser('apoteker', [['koreksi_stok', 'UPDATE']]);
        $otherWarehouse = $this->createUser('gudang-lain', [['koreksi_stok', 'INSERT']]);
        $medicine = $this->createMedicine();
        $location = $this->createLocation();
        $batch = $this->createBatch($medicine, $location, 'CORR-APPROVE', 7);
        $data = [
            'id_batch' => $batch->id_batch,
            'jumlah_baru' => 12,
            'alasan' => 'Hasil hitung fisik',
        ];

        $this->actingAs($warehouse)
            ->post(route('backend.koreksi-stok.store'), $data)
            ->assertSessionHasNoErrors();

        $koreksi = KoreksiStok::query()->firstOrFail();
        $this->assertSame('diajukan', $koreksi->status);
        $this->assertSame($warehouse->id_pengguna, $koreksi->diajukan_oleh);
        $this->assertNull($koreksi->disetujui_oleh);
        $this->assertNull($koreksi->tgl_persetujuan);
        $this->assertSame(7, $batch->fresh()->jumlah_stok);
        $this->assertSame(1, DB::table('log_aktivitas')->count());

        $this->get(route('backend.koreksi-stok.show', $koreksi))
            ->assertOk()
            ->assertSee('Hasil hitung fisik');
        $this->actingAs($otherWarehouse)
            ->get(route('backend.koreksi-stok.index'))
            ->assertOk()
            ->assertDontSee('CORR-APPROVE');
        $this->actingAs($pharmacist)
            ->get(route('backend.koreksi-stok.index'))
            ->assertOk()
            ->assertSee('CORR-APPROVE');

        $this->post(route('backend.koreksi-stok.decide', $koreksi), ['status' => 'disetujui'])
            ->assertSessionHasNoErrors();

        $koreksi->refresh();
        $this->assertSame('disetujui', $koreksi->status);
        $this->assertSame($pharmacist->id_pengguna, $koreksi->disetujui_oleh);
        $this->assertNotNull($koreksi->tgl_persetujuan);
        $this->assertSame(12, $batch->fresh()->jumlah_stok);
        $this->assertSame(2, DB::table('log_aktivitas')->count());
        $this->assertDatabaseHas('log_aktivitas', [
            'tindakan' => 'AJUKAN_KOREKSI',
            'objek' => 'koreksi_stok',
        ]);
        $this->assertDatabaseHas('log_aktivitas', [
            'tindakan' => 'KOREKSI_DISETUJUI',
            'objek' => 'koreksi_stok',
        ]);

        $this->from(route('backend.koreksi-stok.show', $koreksi))
            ->post(route('backend.koreksi-stok.decide', $koreksi), ['status' => 'ditolak'])
            ->assertRedirect(route('backend.koreksi-stok.show', $koreksi))
            ->assertSessionHasErrors('status');

        $this->from(route('backend.koreksi-stok.show', $koreksi))
            ->post(route('backend.koreksi-stok.decide', $koreksi), ['status' => 'diajukan'])
            ->assertRedirect(route('backend.koreksi-stok.show', $koreksi))
            ->assertSessionHasErrors('status');

        $this->assertSame(12, $batch->fresh()->jumlah_stok);
        $this->assertSame(2, DB::table('log_aktivitas')->count());
    }

    public function test_rejected_correction_logs_the_decision_without_changing_stock(): void
    {
        $warehouse = $this->createUser('gudang', [['koreksi_stok', 'INSERT']]);
        $pharmacist = $this->createUser('apoteker', [['koreksi_stok', 'UPDATE']]);
        $medicine = $this->createMedicine();
        $location = $this->createLocation();
        $batch = $this->createBatch($medicine, $location, 'CORR-REJECT', 5);

        $this->actingAs($warehouse)
            ->post(route('backend.koreksi-stok.store'), [
                'id_batch' => $batch->id_batch,
                'jumlah_baru' => 0,
                'alasan' => 'Pengajuan untuk ditolak',
            ])
            ->assertSessionHasNoErrors();

        $koreksi = KoreksiStok::query()->firstOrFail();
        $this->actingAs($pharmacist)
            ->post(route('backend.koreksi-stok.decide', $koreksi), ['status' => 'ditolak'])
            ->assertSessionHasNoErrors();

        $this->assertSame('ditolak', $koreksi->fresh()->status);
        $this->assertSame($pharmacist->id_pengguna, $koreksi->fresh()->disetujui_oleh);
        $this->assertNotNull($koreksi->fresh()->tgl_persetujuan);
        $this->assertSame(5, $batch->fresh()->jumlah_stok);
        $this->assertSame(2, DB::table('log_aktivitas')->count());
        $this->assertDatabaseHas('log_aktivitas', [
            'tindakan' => 'KOREKSI_DITOLAK',
            'objek' => 'koreksi_stok',
        ]);
    }

    public function test_only_authorized_roles_can_create_view_and_decide_corrections(): void
    {
        $warehouse = $this->createUser('gudang', [['koreksi_stok', 'INSERT']]);
        $pharmacist = $this->createUser('apoteker', [['koreksi_stok', 'UPDATE']]);
        $cashier = $this->createUser('kasir', [['obat', 'SELECT']]);
        $medicine = $this->createMedicine();
        $location = $this->createLocation();
        $batch = $this->createBatch($medicine, $location, 'CORR-AUTH', 3);

        $this->actingAs($pharmacist)
            ->get(route('backend.koreksi-stok.create'))
            ->assertForbidden();
        $this->actingAs($cashier)
            ->get(route('backend.koreksi-stok.index'))
            ->assertForbidden();
        $this->actingAs($warehouse)
            ->from(route('backend.koreksi-stok.create'))
            ->post(route('backend.koreksi-stok.store'), [
                'id_batch' => 999,
                'jumlah_baru' => -1,
                'alasan' => str_repeat('x', 256),
            ])
            ->assertRedirect(route('backend.koreksi-stok.create'))
            ->assertSessionHasErrors(['id_batch', 'jumlah_baru', 'alasan']);

        $this->post(route('backend.koreksi-stok.store'), [
            'id_batch' => $batch->id_batch,
            'jumlah_baru' => 4,
            'alasan' => 'Menunggu keputusan apoteker',
        ])->assertSessionHasNoErrors();

        $koreksi = KoreksiStok::query()->firstOrFail();
        $this->post(route('backend.koreksi-stok.decide', $koreksi), ['status' => 'disetujui'])
            ->assertForbidden();

        $this->assertSame('diajukan', $koreksi->fresh()->status);
        $this->assertSame(3, $batch->fresh()->jumlah_stok);
        $this->assertSame(1, DB::table('log_aktivitas')->count());
    }

    private function createUser(string $roleName, array $permissions): Pengguna
    {
        $roleId = DB::table('peran')->insertGetId([
            'nama_peran' => $roleName,
            'keterangan' => null,
        ], 'id_peran');

        foreach ($permissions as [$object, $action]) {
            DB::table('izin_akses')->insert([
                'id_peran' => $roleId,
                'objek' => $object,
                'tindakan' => $action,
                'catatan' => null,
            ]);
        }

        return Pengguna::create([
            'nama_pengguna' => ucfirst($roleName),
            'username' => $roleName.'-test',
            'password_hash' => 'test-hash',
            'salt' => null,
            'id_peran' => $roleId,
            'status_akun' => 'aktif',
            'created_at' => now(),
        ]);
    }

    private function createMedicine(string $code = 'TEST-001', string $name = 'Obat Uji'): Obat
    {
        return Obat::create([
            'kode_obat' => $code,
            'nama_obat' => $name,
            'satuan' => 'strip',
            'harga_beli' => '3000.00',
            'harga_jual' => '4500.00',
            'stok_minimum' => 1,
        ]);
    }

    private function createSupplier(): Pemasok
    {
        return Pemasok::create(['nama_pemasok' => 'Pemasok Uji']);
    }

    private function createLocation(): LokasiPenyimpanan
    {
        return LokasiPenyimpanan::create([
            'kode_lokasi' => 'RAK-UJI',
            'nama_lokasi' => 'Rak Uji',
        ]);
    }

    private function createBatch(Obat $medicine, LokasiPenyimpanan $location, string $number, int $stock): BatchObat
    {
        return BatchObat::create([
            'nomor_batch' => $number,
            'id_obat' => $medicine->id_obat,
            'tanggal_kedaluwarsa' => now()->addYear()->toDateString(),
            'id_lokasi' => $location->id_lokasi,
            'jumlah_stok' => $stock,
        ]);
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
            $table->timestamp('waktu')->nullable();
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
