<?php

namespace Tests\Unit;

use App\Http\Resources\ObatResource;
use App\Models\IzinAkses;
use App\Models\Obat;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Services\PermissionService;
use Illuminate\Http\Request;
use Tests\TestCase;

class PermissionServiceTest extends TestCase
{
    public function test_legacy_and_canonical_permission_rows_enforce_the_role_matrix(): void
    {
        $service = new PermissionService();

        $owner = $this->userWithPermissions('aktif', [
            ['objek' => 'laporan persediaan, penerimaan, penjualan', 'tindakan' => 'SELECT'],
        ]);
        $this->assertTrue($service->allows($owner, 'laporan_persediaan', 'SELECT'));
        $this->assertTrue($service->allows($owner, 'laporan_penjualan', 'SELECT'));
        $this->assertFalse($service->allows($owner, 'obat_keluar', 'SELECT'));

        $pharmacist = $this->userWithPermissions('aktif', [
            ['objek' => 'obat', 'tindakan' => 'SELECT'],
            ['objek' => 'obat', 'tindakan' => 'INSERT'],
            ['objek' => 'obat', 'tindakan' => 'UPDATE'],
            ['objek' => 'koreksi_stok', 'tindakan' => 'UPDATE'],
        ]);
        $this->assertTrue($service->allows($pharmacist, 'obat', 'UPDATE'));
        $this->assertTrue($service->allows($pharmacist, 'koreksi_stok', 'UPDATE'));
        $this->assertFalse($service->allows($pharmacist, 'pemasok', 'INSERT'));

        $warehouse = $this->userWithPermissions('aktif', [
            ['objek' => 'obat_masuk / detail_obat_masuk', 'tindakan' => 'INSERT'],
            ['objek' => 'batch_obat', 'tindakan' => 'SELECT'],
            ['objek' => 'lokasi_penyimpanan', 'tindakan' => 'SELECT'],
            ['objek' => 'lokasi_penyimpanan', 'tindakan' => 'INSERT'],
            ['objek' => 'lokasi_penyimpanan', 'tindakan' => 'UPDATE'],
        ]);
        $this->assertTrue($service->allows($warehouse, 'detail_obat_masuk', 'INSERT'));
        $this->assertTrue($service->allows($warehouse, 'batch_obat', 'SELECT'));
        $this->assertFalse($service->allows($warehouse, 'batch_obat', 'UPDATE'));
        $this->assertTrue($service->allows($warehouse, 'lokasi_penyimpanan', 'UPDATE'));
        $this->assertFalse($service->allows($warehouse, 'lokasi_penyimpanan', 'DELETE'));

        $purchasing = $this->userWithPermissions('aktif', [
            ['objek' => 'pemasok', 'tindakan' => 'SELECT'],
            ['objek' => 'pemasok', 'tindakan' => 'INSERT'],
            ['objek' => 'pemasok', 'tindakan' => 'UPDATE'],
            ['objek' => 'obat_masuk', 'tindakan' => 'SELECT'],
        ]);
        $this->assertTrue($service->allows($purchasing, 'pemasok', 'UPDATE'));
        $this->assertTrue($service->allows($purchasing, 'pemasok', 'SELECT'));
        $this->assertTrue($service->allows($purchasing, 'obat_masuk', 'SELECT'));
        $this->assertFalse($service->allows($purchasing, 'obat_masuk', 'INSERT'));

        $cashier = $this->userWithPermissions('aktif', [
            ['objek' => 'obat (tanpa harga_beli)', 'tindakan' => 'SELECT'],
            ['objek' => 'detail_obat_keluar', 'tindakan' => 'INSERT'],
        ]);
        $this->assertTrue($service->allows($cashier, 'obat', 'SELECT'));
        $this->assertTrue($service->allows($cashier, 'detail_obat_keluar', 'INSERT'));
        $this->assertFalse($service->allows($cashier, 'obat', 'UPDATE'));
        $this->assertFalse($service->canViewPurchasePrice($cashier));
        $this->assertTrue($service->canViewPurchasePrice($this->userWithRole('apoteker')));

        $technical = $this->userWithPermissions('aktif', [
            ['objek' => 'db_apotek', 'tindakan' => 'ALL'],
        ]);
        $this->assertTrue($service->allows($technical, 'pengguna', 'UPDATE'));
        $this->assertTrue($service->allows($technical, 'konfigurasi_sistem', 'DELETE'));
        $this->assertFalse($service->allows($technical, 'obat_keluar', 'INSERT'));

        $inactive = $this->userWithPermissions('nonaktif', [
            ['objek' => 'obat', 'tindakan' => 'SELECT'],
        ]);
        $this->assertFalse($service->allows($inactive, 'obat', 'SELECT'));
        $this->assertFalse($service->allows($owner, 'unknown_resource', 'SELECT'));
    }

    public function test_obat_resource_excludes_purchase_price_from_cashier_responses(): void
    {
        $cashier = $this->userWithRole('kasir');
        $cashierData = $this->resourceData($cashier);

        $this->assertArrayNotHasKey('harga_beli', $cashierData);
        $this->assertSame('4500.00', $cashierData['harga_jual']);

        $pharmacistData = $this->resourceData($this->userWithRole('apoteker'));

        $this->assertSame('3000.00', $pharmacistData['harga_beli']);
    }

    private function userWithPermissions(string $status, array $permissions): Pengguna
    {
        $role = new Peran();
        $role->setRelation('izinAkses', collect(array_map(
            fn (array $permission) => new IzinAkses($permission),
            $permissions
        )));

        $user = new Pengguna(['status_akun' => $status]);
        $user->setRelation('peran', $role);

        return $user;
    }

    private function userWithRole(string $roleName): Pengguna
    {
        $role = new Peran(['nama_peran' => $roleName]);
        $user = new Pengguna(['status_akun' => 'aktif']);
        $user->setRelation('peran', $role);

        return $user;
    }

    private function resourceData(Pengguna $user): array
    {
        $request = Request::create('/');
        $request->setUserResolver(fn () => $user);

        return (new ObatResource(new Obat([
            'id_obat' => 1,
            'kode_obat' => 'OBT001',
            'nama_obat' => 'Paracetamol',
            'harga_beli' => '3000.00',
            'harga_jual' => '4500.00',
            'stok_minimum' => 20,
        ])))->toArray($request);
    }
}
