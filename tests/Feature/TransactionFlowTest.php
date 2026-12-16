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

    public function test_inventory_dashboard_and_report_are_permission_scoped_and_filtered(): void
    {
        $warehouse = $this->createUser('gudang', [['batch_obat', 'SELECT']]);
        $cashier = $this->createUser('kasir', [['obat', 'SELECT']]);
        $medicine = $this->createMedicine();
        $otherMedicine = $this->createMedicine('TEST-002', 'Obat Kedua');
        $location = $this->createLocation();
        $otherLocation = LokasiPenyimpanan::create([
            'kode_lokasi' => 'RAK-UJI-2',
            'nama_lokasi' => 'Rak Uji 2',
        ]);
        $nearBatch = $this->createBatch($medicine, $location, 'INV-NEAR', 5);
        $nearBatch->update(['tanggal_kedaluwarsa' => now()->addDays(30)->toDateString()]);
        $this->createBatch($otherMedicine, $otherLocation, 'INV-FAR', 0);

        $this->actingAs($warehouse)
            ->get(route('backend.laporan.persediaan', [
                'q' => 'TEST-001',
                'id_lokasi' => $location->id_lokasi,
                'kedaluwarsa' => 'mendekati',
                'kondisi_stok' => 'cukup',
            ]))
            ->assertOk()
            ->assertSee('INV-NEAR')
            ->assertDontSee('INV-FAR')
            ->assertDontSee('3000.00');

        $this->get(route('backend.beranda'))
            ->assertOk()
            ->assertSee('Stok per Batch dan Lokasi')
            ->assertSee('INV-NEAR')
            ->assertSee('Obat Kedua');

        $this->actingAs($cashier)
            ->get(route('backend.laporan.persediaan'))
            ->assertForbidden();
        $this->get(route('backend.beranda'))
            ->assertOk()
            ->assertSee('Dashboard stok tidak tersedia')
            ->assertDontSee('INV-NEAR');
    }

    public function test_transaction_reports_filter_inclusive_dates_scope_roles_and_hide_purchase_prices(): void
    {
        $owner = $this->createUser('pemilik', [
            ['laporan_penerimaan', 'SELECT'],
            ['laporan_penjualan', 'SELECT'],
        ]);
        $purchasing = $this->createUser('pembelian', [
            ['obat_masuk', 'SELECT'],
            ['detail_obat_masuk', 'SELECT'],
        ]);
        $warehouse = $this->createUser('gudang', [
            ['obat_masuk', 'INSERT'],
            ['detail_obat_masuk', 'INSERT'],
        ]);
        $otherWarehouse = $this->createUser('gudang-lain', [
            ['obat_masuk', 'INSERT'],
            ['detail_obat_masuk', 'INSERT'],
        ]);
        $cashier = $this->createUser('kasir', [
            ['obat', 'SELECT'],
            ['obat_keluar', 'INSERT'],
            ['detail_obat_keluar', 'INSERT'],
        ]);
        $otherCashier = $this->createUser('kasir-lain', [
            ['obat', 'SELECT'],
            ['obat_keluar', 'INSERT'],
            ['detail_obat_keluar', 'INSERT'],
        ]);
        $medicine = $this->createMedicine();
        $supplier = $this->createSupplier();
        $location = $this->createLocation();
        $batch = $this->createBatch($medicine, $location, 'REPORT-BATCH', 100);

        $this->insertIncomingReportRecord(
            $warehouse,
            $supplier,
            $batch,
            'IN-REPORT-001',
            '2026-12-10 23:59:59',
            2,
            '3000.00'
        );
        $this->insertIncomingReportRecord(
            $otherWarehouse,
            $supplier,
            $batch,
            'IN-REPORT-002',
            '2026-12-11 00:00:00',
            3,
            '6500.00'
        );

        $dateFilter = ['dari' => '2026-12-10', 'sampai' => '2026-12-10'];
        $this->actingAs($owner)
            ->get(route('backend.laporan.penerimaan', $dateFilter))
            ->assertOk()
            ->assertSee('IN-REPORT-001')
            ->assertDontSee('IN-REPORT-002')
            ->assertDontSee('Total Pembelian')
            ->assertDontSee('6.000,00');

        $this->actingAs($purchasing)
            ->get(route('backend.laporan.penerimaan', $dateFilter))
            ->assertOk()
            ->assertSee('IN-REPORT-001')
            ->assertSee('Total Pembelian')
            ->assertSee('6.000,00');

        $this->actingAs($warehouse)
            ->get(route('backend.laporan.penerimaan'))
            ->assertOk()
            ->assertSee('IN-REPORT-001')
            ->assertDontSee('IN-REPORT-002')
            ->assertDontSee('Total Pembelian');

        $this->insertSaleReportRecord($cashier, $batch, 'OUT-REPORT-001', '2026-12-10 23:59:59');
        $this->insertSaleReportRecord($otherCashier, $batch, 'OUT-REPORT-002', '2026-12-11 00:00:00');
        $this->actingAs($owner)
            ->get(route('backend.laporan.penjualan', $dateFilter))
            ->assertOk()
            ->assertSee('OUT-REPORT-001')
            ->assertDontSee('OUT-REPORT-002')
            ->assertDontSee('3000.00');

        $this->actingAs($cashier)
            ->get(route('backend.laporan.penjualan'))
            ->assertOk()
            ->assertSee('OUT-REPORT-001')
            ->assertDontSee('OUT-REPORT-002')
            ->assertDontSee('3000.00');

        for ($index = 0; $index < 21; $index++) {
            $this->insertSaleReportRecord(
                $cashier,
                $batch,
                sprintf('OUT-PAGE-%02d', $index),
                '2026-12-01 10:00:00'
            );
        }

        $this->get(route('backend.laporan.penjualan', ['page' => 2]))
            ->assertOk()
            ->assertSee('OUT-PAGE-00');
    }

    public function test_correction_report_is_scoped_and_audit_is_read_only_for_its_authorized_role(): void
    {
        $warehouse = $this->createUser('gudang', [['koreksi_stok', 'INSERT']]);
        $otherWarehouse = $this->createUser('gudang-lain', [['koreksi_stok', 'INSERT']]);
        $pharmacist = $this->createUser('apoteker', [['koreksi_stok', 'UPDATE']]);
        $technical = $this->createUser('teknis', [['log_aktivitas', 'SELECT']]);
        $cashier = $this->createUser('kasir', [['obat', 'SELECT']]);
        $medicine = $this->createMedicine();
        $location = $this->createLocation();
        $batch = $this->createBatch($medicine, $location, 'AUDIT-BATCH', 9);
        $firstCorrectionId = $this->insertCorrectionReportRecord(
            $warehouse,
            $batch,
            8,
            'diajukan',
            '2026-12-10 12:00:00'
        );
        $this->insertCorrectionReportRecord(
            $otherWarehouse,
            $batch,
            7,
            'ditolak',
            '2026-12-11 12:00:00'
        );

        $this->actingAs($warehouse)
            ->get(route('backend.laporan.koreksi'))
            ->assertOk()
            ->assertSee('AUDIT-BATCH')
            ->assertSee('Hasil koreksi 8')
            ->assertDontSee('Hasil koreksi 7');
        $this->actingAs($pharmacist)
            ->get(route('backend.laporan.koreksi', ['status' => 'diajukan']))
            ->assertOk()
            ->assertSee('Hasil koreksi 8')
            ->assertDontSee('Hasil koreksi 7');

        $this->actingAs($technical)
            ->get(route('backend.audit.index', [
                'dari' => today()->toDateString(),
                'sampai' => today()->toDateString(),
                'objek' => 'koreksi_stok',
            ]))
            ->assertOk()
            ->assertSee('AJUKAN_KOREKSI')
            ->assertDontSee('KOREKSI_DITOLAK');

        $this->actingAs($cashier)
            ->get(route('backend.audit.index'))
            ->assertForbidden();
        $this->post(route('backend.audit.index'), [])->assertMethodNotAllowed();
        $this->assertSame(2, DB::table('log_aktivitas')->count());
        $this->assertDatabaseHas('koreksi_stok', ['id_koreksi' => $firstCorrectionId]);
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

    private function insertIncomingReportRecord(
        Pengguna $user,
        Pemasok $supplier,
        BatchObat $batch,
        string $number,
        string $date,
        int $quantity,
        string $purchasePrice
    ): void {
        $incomingId = DB::table('obat_masuk')->insertGetId([
            'no_transaksi' => $number,
            'tanggal' => $date,
            'id_pemasok' => $supplier->id_pemasok,
            'id_pengguna' => $user->id_pengguna,
        ], 'id_masuk');

        DB::table('detail_obat_masuk')->insert([
            'id_masuk' => $incomingId,
            'id_batch' => $batch->id_batch,
            'jumlah' => $quantity,
            'harga_beli' => $purchasePrice,
        ]);
    }

    private function insertSaleReportRecord(
        Pengguna $user,
        BatchObat $batch,
        string $number,
        string $date
    ): void {
        $outgoingId = DB::table('obat_keluar')->insertGetId([
            'no_transaksi' => $number,
            'tanggal' => $date,
            'tujuan_pengeluaran' => 'penjualan',
            'id_pengguna' => $user->id_pengguna,
        ], 'id_keluar');

        DB::table('detail_obat_keluar')->insert([
            'id_keluar' => $outgoingId,
            'id_batch' => $batch->id_batch,
            'jumlah' => 1,
            'harga_jual' => '4500.00',
        ]);
    }

    private function insertCorrectionReportRecord(
        Pengguna $user,
        BatchObat $batch,
        int $newStock,
        string $status,
        string $requestedAt
    ): int {
        return DB::table('koreksi_stok')->insertGetId([
            'id_batch' => $batch->id_batch,
            'jumlah_baru' => $newStock,
            'alasan' => 'Hasil koreksi '.$newStock,
            'diajukan_oleh' => $user->id_pengguna,
            'tgl_pengajuan' => $requestedAt,
            'status' => $status,
            'disetujui_oleh' => null,
            'tgl_persetujuan' => null,
        ], 'id_koreksi');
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
