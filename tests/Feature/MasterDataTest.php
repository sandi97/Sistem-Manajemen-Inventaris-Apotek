<?php

namespace Tests\Feature;

use App\Models\LokasiPenyimpanan;
use App\Models\Obat;
use App\Models\Pemasok;
use App\Models\Pengguna;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MasterDataTest extends TestCase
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
    }

    protected function tearDown(): void
    {
        DB::purge('sqlite');

        parent::tearDown();
    }

    public function test_apoteker_can_create_and_update_medicines_with_validated_fields(): void
    {
        $apoteker = $this->createUser('apoteker', [
            ['obat', 'SELECT'],
            ['obat', 'INSERT'],
            ['obat', 'UPDATE'],
        ]);
        $this->actingAs($apoteker);

        $data = [
            'kode_obat' => 'TEST-001',
            'nama_obat' => 'Obat Uji',
            'jenis_obat' => null,
            'satuan' => 'strip',
            'deskripsi' => null,
            'harga_beli' => '12.50',
            'harga_jual' => '20.00',
            'stok_minimum' => 0,
        ];

        $this->post(route('backend.obat.store'), $data)
            ->assertRedirect(route('backend.obat.index'));

        $this->assertDatabaseHas('obat', [
            'kode_obat' => 'TEST-001',
            'jenis_obat' => null,
            'deskripsi' => null,
            'harga_beli' => '12.50',
        ]);

        $obat = Obat::query()->where('kode_obat', 'TEST-001')->firstOrFail();
        $data['nama_obat'] = 'Obat Uji Diperbarui';
        $data['harga_beli'] = '15.00';

        $this->put(route('backend.obat.update', $obat), $data)
            ->assertRedirect(route('backend.obat.index'));

        $this->assertDatabaseHas('obat', [
            'id_obat' => $obat->id_obat,
            'nama_obat' => 'Obat Uji Diperbarui',
            'harga_beli' => '15.00',
        ]);

        $this->from(route('backend.obat.create'))
            ->post(route('backend.obat.store'), $data)
            ->assertRedirect(route('backend.obat.create'))
            ->assertSessionHasErrors('kode_obat');

        $missingRequiredField = $data;
        unset($missingRequiredField['nama_obat']);
        $missingRequiredField['kode_obat'] = 'TEST-002';

        $this->from(route('backend.obat.create'))
            ->post(route('backend.obat.store'), $missingRequiredField)
            ->assertRedirect(route('backend.obat.create'))
            ->assertSessionHasErrors('nama_obat');

        $invalid = $data;
        $invalid['kode_obat'] = 'TEST-003';
        $invalid['harga_jual'] = '20.001';
        $invalid['stok_minimum'] = -1;

        $this->from(route('backend.obat.create'))
            ->post(route('backend.obat.store'), $invalid)
            ->assertRedirect(route('backend.obat.create'))
            ->assertSessionHasErrors(['harga_jual', 'stok_minimum']);
    }

    public function test_cashier_catalog_omits_purchase_price_and_rejects_price_injection(): void
    {
        $cashier = $this->createUser('kasir', [
            ['obat', 'SELECT'],
            ['obat', 'INSERT'],
        ]);
        Obat::create([
            'kode_obat' => 'SAFE-001',
            'nama_obat' => 'Paracetamol',
            'satuan' => 'strip',
            'harga_beli' => '3000.00',
            'harga_jual' => '4500.00',
            'stok_minimum' => 10,
        ]);

        $this->actingAs($cashier)
            ->get(route('backend.obat.index'))
            ->assertOk()
            ->assertSee('4500.00')
            ->assertDontSee('Harga Beli')
            ->assertDontSee('3000.00');

        $this->actingAs($cashier)
            ->post(route('backend.obat.store'), [
                'kode_obat' => 'SAFE-002',
                'nama_obat' => 'Obat Baru',
                'satuan' => 'strip',
                'harga_beli' => '1.00',
                'harga_jual' => '2.00',
                'stok_minimum' => 0,
            ])
            ->assertSessionHasErrors('harga_beli');

        $this->assertDatabaseMissing('obat', ['kode_obat' => 'SAFE-002']);
        $this->actingAs($cashier)
            ->get(route('backend.obat.edit', 1))
            ->assertForbidden();
    }

    public function test_warehouse_manages_locations_and_only_reads_batch_stock(): void
    {
        $warehouse = $this->createUser('gudang', [
            ['lokasi_penyimpanan', 'SELECT'],
            ['lokasi_penyimpanan', 'INSERT'],
            ['lokasi_penyimpanan', 'UPDATE'],
            ['batch_obat', 'SELECT'],
        ]);
        $this->actingAs($warehouse);

        $this->post(route('backend.lokasi.store'), [
            'kode_lokasi' => 'RAK-TEST',
            'nama_lokasi' => 'Rak Uji',
            'keterangan' => null,
        ])->assertRedirect(route('backend.lokasi.index'));

        $lokasi = LokasiPenyimpanan::query()->where('kode_lokasi', 'RAK-TEST')->firstOrFail();
        $this->put(route('backend.lokasi.update', $lokasi), [
            'kode_lokasi' => 'RAK-TEST',
            'nama_lokasi' => 'Rak Diperbarui',
            'keterangan' => 'zona A',
        ])->assertRedirect(route('backend.lokasi.index'));

        $this->assertDatabaseHas('lokasi_penyimpanan', [
            'id_lokasi' => $lokasi->id_lokasi,
            'nama_lokasi' => 'Rak Diperbarui',
        ]);

        Obat::create([
            'kode_obat' => 'BATCH-001',
            'nama_obat' => 'Obat Batch',
            'satuan' => 'strip',
            'harga_beli' => 10,
            'harga_jual' => 20,
            'stok_minimum' => 1,
        ]);
        DB::table('batch_obat')->insert([
            'nomor_batch' => 'B-001',
            'id_obat' => 1,
            'tanggal_kedaluwarsa' => '2027-12-31',
            'id_lokasi' => $lokasi->id_lokasi,
            'jumlah_stok' => 93,
        ]);

        $this->get(route('backend.batch-obat.index'))
            ->assertOk()
            ->assertSee('B-001')
            ->assertSee('93')
            ->assertDontSee('name="jumlah_stok"');

        $this->get('/backend/batch-obat/1/edit')->assertNotFound();

        $this->from(route('backend.lokasi.create'))
            ->post(route('backend.lokasi.store'), [
                'kode_lokasi' => 'RAK-TEST',
                'nama_lokasi' => 'Duplikat',
            ])
            ->assertRedirect(route('backend.lokasi.create'))
            ->assertSessionHasErrors('kode_lokasi');
    }

    public function test_warehouse_cannot_access_the_cashier_pos(): void
    {
        $warehouse = $this->createUser('gudang', [
            ['obat', 'SELECT'],
            ['obat_keluar', 'INSERT'],
            ['detail_obat_keluar', 'INSERT'],
        ]);

        $this->actingAs($warehouse)
            ->get(route('backend.pos'))
            ->assertForbidden();

        $this->get(route('backend.obat-keluar.index'))
            ->assertForbidden();
    }

    public function test_purchasing_role_can_create_and_update_suppliers_but_not_manage_medicines(): void
    {
        $buyer = $this->createUser('pembelian', [
            ['pemasok', 'SELECT'],
            ['pemasok', 'INSERT'],
            ['pemasok', 'UPDATE'],
        ]);
        $this->actingAs($buyer);

        $this->post(route('backend.pemasok.store'), [
            'nama_pemasok' => 'Pemasok Uji',
            'alamat' => null,
            'telepon' => null,
            'email' => null,
        ])->assertRedirect(route('backend.pemasok.index'));

        $pemasok = Pemasok::query()->where('nama_pemasok', 'Pemasok Uji')->firstOrFail();
        $this->put(route('backend.pemasok.update', $pemasok), [
            'nama_pemasok' => 'Pemasok Diperbarui',
            'alamat' => 'Alamat Uji',
            'telepon' => '0812345678',
            'email' => 'supplier@example.test',
        ])->assertRedirect(route('backend.pemasok.index'));

        $this->assertDatabaseHas('pemasok', [
            'id_pemasok' => $pemasok->id_pemasok,
            'email' => 'supplier@example.test',
        ]);

        $this->get(route('backend.obat.index'))->assertForbidden();

        $this->from(route('backend.pemasok.create'))
            ->post(route('backend.pemasok.store'), [
                'nama_pemasok' => str_repeat('x', 101),
                'email' => 'not-an-email',
            ])
            ->assertRedirect(route('backend.pemasok.create'))
            ->assertSessionHasErrors(['nama_pemasok', 'email']);

        $this->from(route('backend.pemasok.create'))
            ->post(route('backend.pemasok.store'), [
                'email' => null,
            ])
            ->assertRedirect(route('backend.pemasok.create'))
            ->assertSessionHasErrors('nama_pemasok');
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

        Schema::create('lokasi_penyimpanan', function (Blueprint $table) {
            $table->increments('id_lokasi');
            $table->string('kode_lokasi', 20)->unique();
            $table->string('nama_lokasi', 100);
            $table->string('keterangan', 150)->nullable();
        });

        Schema::create('pemasok', function (Blueprint $table) {
            $table->increments('id_pemasok');
            $table->string('nama_pemasok', 100);
            $table->string('alamat', 255)->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('email', 100)->nullable();
        });

        Schema::create('batch_obat', function (Blueprint $table) {
            $table->increments('id_batch');
            $table->string('nomor_batch', 50);
            $table->unsignedInteger('id_obat');
            $table->date('tanggal_kedaluwarsa');
            $table->unsignedInteger('id_lokasi');
            $table->integer('jumlah_stok')->default(0);
        });

        Schema::create('obat_masuk', function (Blueprint $table) {
            $table->increments('id_masuk');
            $table->string('no_transaksi', 50);
            $table->dateTime('tanggal');
            $table->unsignedInteger('id_pemasok');
        });
    }
}
