<?php

namespace Database\Seeders;

use App\Models\BatchObat;
use App\Models\DetailObatKeluar;
use App\Models\DetailObatMasuk;
use App\Models\KoreksiStok;
use App\Models\LokasiPenyimpanan;
use App\Models\Obat;
use App\Models\ObatKeluar;
use App\Models\ObatMasuk;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\Peran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class MockDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $roles = Peran::query()->pluck('id_peran', 'nama_peran');

            if ($roles->isEmpty()) {
                throw new RuntimeException('Data peran belum tersedia. Jalankan ApotekSeeder terlebih dahulu.');
            }

            $this->seedExtraUsers($roles);

            $lokasiMap = $this->seedLokasi();
            $pemasokMap = $this->seedPemasok();
            $obatMap = $this->seedObat();
            $batchMap = $this->seedBatches($obatMap, $lokasiMap);

            $actors = [
                'gudang' => $this->resolveActor('gudang', ['gudang', 'gudang01']),
                'kasir' => $this->resolveActor('kasir', ['kasir', 'kasir01']),
                'apoteker' => $this->resolveActor('apoteker', ['apoteker', 'apoteker01']),
            ];

            $this->seedObatMasuk($pemasokMap, $obatMap, $batchMap, $actors['gudang']);
            $this->seedObatKeluar($obatMap, $batchMap, $actors['kasir'], $actors['gudang']);
            $this->seedKoreksiStok($batchMap, $actors['gudang'], $actors['apoteker']);
        });
    }

    /**
     * @param  Collection<string, int>  $roles
     */
    private function seedExtraUsers(Collection $roles): void
    {
        $extraUsers = [
            [
                'username' => 'kasir02',
                'nama_pengguna' => 'Siti Rahma (Kasir)',
                'nama_peran' => 'kasir',
                'status_akun' => 'aktif',
                'password' => 'Kasir@123456',
            ],
            [
                'username' => 'gudang02',
                'nama_pengguna' => 'Rina Permata (Nonaktif)',
                'nama_peran' => 'gudang',
                'status_akun' => 'nonaktif',
                'password' => 'Gudang@12345',
            ],
        ];

        foreach ($extraUsers as $user) {
            $roleId = $roles->get($user['nama_peran']);

            if ($roleId === null) {
                continue;
            }

            Pengguna::query()->firstOrCreate(
                ['username' => $user['username']],
                [
                    'nama_pengguna' => $user['nama_pengguna'],
                    'password_hash' => Hash::make($user['password']),
                    'salt' => null,
                    'id_peran' => $roleId,
                    'status_akun' => $user['status_akun'],
                    'created_at' => now(),
                ]
            );
        }
    }

    /**
     * @return array<string, LokasiPenyimpanan>
     */
    private function seedLokasi(): array
    {
        $locations = [
            ['kode_lokasi' => 'RAK-A1', 'nama_lokasi' => 'Rak A1', 'keterangan' => 'Obat bebas'],
            ['kode_lokasi' => 'RAK-A2', 'nama_lokasi' => 'Rak A2', 'keterangan' => 'Vitamin, suplemen, dan elektrolit'],
            ['kode_lokasi' => 'RAK-B1', 'nama_lokasi' => 'Rak B1', 'keterangan' => 'Obat keras'],
            ['kode_lokasi' => 'RAK-B2', 'nama_lokasi' => 'Rak B2', 'keterangan' => 'Antibiotik dan obat resep'],
            ['kode_lokasi' => 'RAK-C1', 'nama_lokasi' => 'Rak C1', 'keterangan' => 'Sirup, suspensi, dan cairan'],
            ['kode_lokasi' => 'RAK-D1', 'nama_lokasi' => 'Rak D1', 'keterangan' => 'Salep, tetes mata, dan antiseptik'],
            ['kode_lokasi' => 'KULKAS-01', 'nama_lokasi' => 'Lemari Pendingin', 'keterangan' => 'Penyimpanan suhu dingin 2-8 C'],
        ];

        foreach ($locations as $location) {
            LokasiPenyimpanan::query()->firstOrCreate(
                ['kode_lokasi' => $location['kode_lokasi']],
                $location
            );
        }

        return LokasiPenyimpanan::query()->get()->keyBy('kode_lokasi')->all();
    }

    /**
     * @return array<string, Pemasok>
     */
    private function seedPemasok(): array
    {
        $suppliers = [
            [
                'nama_pemasok' => 'PT Sehat Farma',
                'alamat' => 'Jl. Raya Bekasi No. 1',
                'telepon' => '0211234567',
                'email' => 'sales@sehatfarma.test',
            ],
            [
                'nama_pemasok' => 'PT Kimia Nusantara PBF',
                'alamat' => 'Jl. Jend. Sudirman Kav. 45, Jakarta',
                'telepon' => '0215550192',
                'email' => 'order@kimianusantara.test',
            ],
            [
                'nama_pemasok' => 'PT Anugrah Medika Distribusi',
                'alamat' => 'Jl. Soekarno Hatta No. 112, Bandung',
                'telepon' => '0227501188',
                'email' => 'distribusi@anugrahmedika.test',
            ],
            [
                'nama_pemasok' => 'PT Bina Sanjaya Farma',
                'alamat' => 'Jl. Pemuda No. 88, Semarang',
                'telepon' => '0248312209',
                'email' => 'cs@binasanjaya.test',
            ],
            [
                'nama_pemasok' => 'CV Sentosa Alkes & Obat',
                'alamat' => 'Jl. Ahmad Yani No. 27, Surabaya',
                'telepon' => '0318294410',
                'email' => 'sales@sentosaalkes.test',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Pemasok::query()->firstOrCreate(
                ['nama_pemasok' => $supplier['nama_pemasok']],
                $supplier
            );
        }

        return Pemasok::query()->get()->keyBy('nama_pemasok')->all();
    }

    /**
     * @return array<string, Obat>
     */
    private function seedObat(): array
    {
        $medicines = [
            ['kode_obat' => 'OBT001', 'nama_obat' => 'Paracetamol 500mg', 'jenis_obat' => 'Tablet', 'satuan' => 'strip', 'deskripsi' => 'Pereda demam dan nyeri', 'harga_beli' => 3000.00, 'harga_jual' => 4500.00, 'stok_minimum' => 20],
            ['kode_obat' => 'OBT002', 'nama_obat' => 'Amoxicillin 500mg', 'jenis_obat' => 'Kapsul', 'satuan' => 'strip', 'deskripsi' => 'Antibiotik', 'harga_beli' => 6000.00, 'harga_jual' => 9000.00, 'stok_minimum' => 15],
            ['kode_obat' => 'OBT003', 'nama_obat' => 'OBH Sirup 100ml', 'jenis_obat' => 'Sirup', 'satuan' => 'botol', 'deskripsi' => 'Obat batuk', 'harga_beli' => 8000.00, 'harga_jual' => 12000.00, 'stok_minimum' => 10],
            ['kode_obat' => 'OBT004', 'nama_obat' => 'Cetirizine 10mg', 'jenis_obat' => 'Tablet', 'satuan' => 'strip', 'deskripsi' => 'Antihistamin pereda gejala alergi', 'harga_beli' => 4500.00, 'harga_jual' => 7000.00, 'stok_minimum' => 20],
            ['kode_obat' => 'OBT005', 'nama_obat' => 'Omeprazole 20mg', 'jenis_obat' => 'Kapsul', 'satuan' => 'strip', 'deskripsi' => 'Penghambat pompa proton untuk asam lambung', 'harga_beli' => 7500.00, 'harga_jual' => 11500.00, 'stok_minimum' => 15],
            ['kode_obat' => 'OBT006', 'nama_obat' => 'Antasida DOEN', 'jenis_obat' => 'Tablet Kunyah', 'satuan' => 'strip', 'deskripsi' => 'Pereda maag dan nyeri ulu hati', 'harga_beli' => 2500.00, 'harga_jual' => 4000.00, 'stok_minimum' => 25],
            ['kode_obat' => 'OBT007', 'nama_obat' => 'Ibuprofen 400mg', 'jenis_obat' => 'Tablet', 'satuan' => 'strip', 'deskripsi' => 'Analgesik dan antiinflamasi nonsteroid', 'harga_beli' => 4000.00, 'harga_jual' => 6500.00, 'stok_minimum' => 20],
            ['kode_obat' => 'OBT008', 'nama_obat' => 'Metformin 500mg', 'jenis_obat' => 'Tablet', 'satuan' => 'strip', 'deskripsi' => 'Antidiabetes oral tipe 2', 'harga_beli' => 3500.00, 'harga_jual' => 5500.00, 'stok_minimum' => 30],
            ['kode_obat' => 'OBT009', 'nama_obat' => 'Amlodipine 5mg', 'jenis_obat' => 'Tablet', 'satuan' => 'strip', 'deskripsi' => 'Antihipertensi penghambat kanal kalsium', 'harga_beli' => 5000.00, 'harga_jual' => 8000.00, 'stok_minimum' => 25],
            ['kode_obat' => 'OBT010', 'nama_obat' => 'Simvastatin 10mg', 'jenis_obat' => 'Tablet', 'satuan' => 'strip', 'deskripsi' => 'Penurun kadar kolesterol darah', 'harga_beli' => 5500.00, 'harga_jual' => 8500.00, 'stok_minimum' => 20],
            ['kode_obat' => 'OBT011', 'nama_obat' => 'Vitamin C 500mg', 'jenis_obat' => 'Tablet', 'satuan' => 'botol', 'deskripsi' => 'Suplemen daya tahan tubuh isi 30 tablet', 'harga_beli' => 18000.00, 'harga_jual' => 26000.00, 'stok_minimum' => 10],
            ['kode_obat' => 'OBT012', 'nama_obat' => 'Zinc Sulfate 20mg', 'jenis_obat' => 'Tablet Dispersibel', 'satuan' => 'strip', 'deskripsi' => 'Terapi pelengkap diare anak', 'harga_beli' => 5000.00, 'harga_jual' => 8000.00, 'stok_minimum' => 15],
            ['kode_obat' => 'OBT013', 'nama_obat' => 'Oralit 200ml', 'jenis_obat' => 'Serbuk', 'satuan' => 'sachet', 'deskripsi' => 'Pengganti cairan dan elektrolit tubuh', 'harga_beli' => 1200.00, 'harga_jual' => 2000.00, 'stok_minimum' => 40],
            ['kode_obat' => 'OBT014', 'nama_obat' => 'Ambroxol Sirup 60ml', 'jenis_obat' => 'Sirup', 'satuan' => 'botol', 'deskripsi' => 'Mukolitik pengencer dahak', 'harga_beli' => 11000.00, 'harga_jual' => 16500.00, 'stok_minimum' => 12],
            ['kode_obat' => 'OBT015', 'nama_obat' => 'Salep Hidrokortison 2.5%', 'jenis_obat' => 'Salep', 'satuan' => 'tube', 'deskripsi' => 'Kortikosteroid topikal pereda gatal', 'harga_beli' => 9000.00, 'harga_jual' => 14000.00, 'stok_minimum' => 10],
            ['kode_obat' => 'OBT016', 'nama_obat' => 'Tetes Mata Kloramfenikol', 'jenis_obat' => 'Tetes Mata', 'satuan' => 'botol', 'deskripsi' => 'Antibiotik topikal infeksi mata', 'harga_beli' => 12000.00, 'harga_jual' => 18000.00, 'stok_minimum' => 10],
            ['kode_obat' => 'OBT017', 'nama_obat' => 'Cefadroxil 500mg', 'jenis_obat' => 'Kapsul', 'satuan' => 'strip', 'deskripsi' => 'Antibiotik spektrum luas golongan sefalosporin', 'harga_beli' => 12500.00, 'harga_jual' => 18500.00, 'stok_minimum' => 15],
            ['kode_obat' => 'OBT018', 'nama_obat' => 'Loperamide 2mg', 'jenis_obat' => 'Tablet', 'satuan' => 'strip', 'deskripsi' => 'Obat antidiare akut', 'harga_beli' => 3500.00, 'harga_jual' => 6000.00, 'stok_minimum' => 15],
            ['kode_obat' => 'OBT019', 'nama_obat' => 'Insulin Glargine Pen', 'jenis_obat' => 'Injeksi', 'satuan' => 'pen', 'deskripsi' => 'Insulin kerja panjang (simpan di lemari pendingin)', 'harga_beli' => 115000.00, 'harga_jual' => 145000.00, 'stok_minimum' => 5],
            ['kode_obat' => 'OBT020', 'nama_obat' => 'Betadine Antiseptik 60ml', 'jenis_obat' => 'Cairan Antiseptik', 'satuan' => 'botol', 'deskripsi' => 'Povidone iodine antiseptik luka luar', 'harga_beli' => 16000.00, 'harga_jual' => 23000.00, 'stok_minimum' => 10],
        ];

        foreach ($medicines as $medicine) {
            Obat::query()->firstOrCreate(
                ['kode_obat' => $medicine['kode_obat']],
                $medicine
            );
        }

        return Obat::query()->get()->keyBy('kode_obat')->all();
    }

    /**
     * @param  array<string, Obat>  $obatMap
     * @param  array<string, LokasiPenyimpanan>  $lokasiMap
     * @return array<string, BatchObat>
     */
    private function seedBatches(array $obatMap, array $lokasiMap): array
    {
        $today = now()->startOfDay();

        $batches = [
            ['nomor_batch' => 'B2601-A', 'kode_obat' => 'OBT001', 'kode_lokasi' => 'RAK-A1', 'exp_days' => 45],
            ['nomor_batch' => 'B2602-A', 'kode_obat' => 'OBT002', 'kode_lokasi' => 'RAK-B2', 'exp_days' => 240],
            ['nomor_batch' => 'B2604-A', 'kode_obat' => 'OBT004', 'kode_lokasi' => 'RAK-A1', 'exp_days' => 70],
            ['nomor_batch' => 'B2604-B', 'kode_obat' => 'OBT004', 'kode_lokasi' => 'RAK-A1', 'exp_days' => 360],
            ['nomor_batch' => 'B2605-A', 'kode_obat' => 'OBT005', 'kode_lokasi' => 'RAK-B1', 'exp_days' => 290],
            ['nomor_batch' => 'B2606-A', 'kode_obat' => 'OBT006', 'kode_lokasi' => 'RAK-A1', 'exp_days' => 310],
            ['nomor_batch' => 'B2607-A', 'kode_obat' => 'OBT007', 'kode_lokasi' => 'RAK-A1', 'exp_days' => 55],
            ['nomor_batch' => 'B2607-B', 'kode_obat' => 'OBT007', 'kode_lokasi' => 'RAK-A1', 'exp_days' => 400],
            ['nomor_batch' => 'B2608-A', 'kode_obat' => 'OBT008', 'kode_lokasi' => 'RAK-B1', 'exp_days' => 330],
            ['nomor_batch' => 'B2609-A', 'kode_obat' => 'OBT009', 'kode_lokasi' => 'RAK-B1', 'exp_days' => 350],
            ['nomor_batch' => 'B2610-A', 'kode_obat' => 'OBT010', 'kode_lokasi' => 'RAK-B1', 'exp_days' => 270],
            ['nomor_batch' => 'B2611-A', 'kode_obat' => 'OBT011', 'kode_lokasi' => 'RAK-A2', 'exp_days' => 420],
            ['nomor_batch' => 'B2612-A', 'kode_obat' => 'OBT012', 'kode_lokasi' => 'RAK-A2', 'exp_days' => 300],
            ['nomor_batch' => 'B2613-A', 'kode_obat' => 'OBT013', 'kode_lokasi' => 'RAK-A2', 'exp_days' => 450],
            ['nomor_batch' => 'B2614-A', 'kode_obat' => 'OBT014', 'kode_lokasi' => 'RAK-C1', 'exp_days' => 200],
            ['nomor_batch' => 'B2615-A', 'kode_obat' => 'OBT015', 'kode_lokasi' => 'RAK-D1', 'exp_days' => 260],
            ['nomor_batch' => 'B2616-A', 'kode_obat' => 'OBT016', 'kode_lokasi' => 'RAK-D1', 'exp_days' => 180],
            ['nomor_batch' => 'B2617-A', 'kode_obat' => 'OBT017', 'kode_lokasi' => 'RAK-B2', 'exp_days' => 210],
            ['nomor_batch' => 'B2618-A', 'kode_obat' => 'OBT018', 'kode_lokasi' => 'RAK-A1', 'exp_days' => -15],
            ['nomor_batch' => 'B2618-B', 'kode_obat' => 'OBT018', 'kode_lokasi' => 'RAK-A1', 'exp_days' => 340],
            ['nomor_batch' => 'B2619-A', 'kode_obat' => 'OBT019', 'kode_lokasi' => 'KULKAS-01', 'exp_days' => 150],
            ['nomor_batch' => 'B2620-A', 'kode_obat' => 'OBT020', 'kode_lokasi' => 'RAK-D1', 'exp_days' => 500],
        ];

        $result = [];

        foreach ($batches as $item) {
            $obat = $obatMap[$item['kode_obat']];
            $lokasi = $lokasiMap[$item['kode_lokasi']];

            $result[$item['nomor_batch']] = BatchObat::query()->firstOrCreate(
                [
                    'nomor_batch' => $item['nomor_batch'],
                    'id_obat' => $obat->id_obat,
                ],
                [
                    'tanggal_kedaluwarsa' => $today->copy()->addDays($item['exp_days'])->toDateString(),
                    'id_lokasi' => $lokasi->id_lokasi,
                    'jumlah_stok' => 0,
                ]
            );
        }

        return $result;
    }

    /**
     * @param  array<string, Pemasok>  $pemasokMap
     * @param  array<string, Obat>  $obatMap
     * @param  array<string, BatchObat>  $batchMap
     */
    private function seedObatMasuk(
        array $pemasokMap,
        array $obatMap,
        array $batchMap,
        Pengguna $gudang
    ): void {
        $receipts = [
            [
                'no_transaksi' => 'IN-MOCK-001',
                'days_ago' => 14,
                'pemasok' => 'PT Sehat Farma',
                'items' => [
                    ['batch' => 'B2601-A', 'kode_obat' => 'OBT001', 'jumlah' => 30],
                    ['batch' => 'B2602-A', 'kode_obat' => 'OBT002', 'jumlah' => 40],
                    ['batch' => 'B2604-A', 'kode_obat' => 'OBT004', 'jumlah' => 35],
                    ['batch' => 'B2606-A', 'kode_obat' => 'OBT006', 'jumlah' => 80],
                    ['batch' => 'B2607-A', 'kode_obat' => 'OBT007', 'jumlah' => 25],
                    ['batch' => 'B2618-A', 'kode_obat' => 'OBT018', 'jumlah' => 15],
                ],
            ],
            [
                'no_transaksi' => 'IN-MOCK-002',
                'days_ago' => 10,
                'pemasok' => 'PT Kimia Nusantara PBF',
                'items' => [
                    ['batch' => 'B2604-B', 'kode_obat' => 'OBT004', 'jumlah' => 60],
                    ['batch' => 'B2605-A', 'kode_obat' => 'OBT005', 'jumlah' => 50],
                    ['batch' => 'B2608-A', 'kode_obat' => 'OBT008', 'jumlah' => 90],
                    ['batch' => 'B2609-A', 'kode_obat' => 'OBT009', 'jumlah' => 70],
                ],
            ],
            [
                'no_transaksi' => 'IN-MOCK-003',
                'days_ago' => 7,
                'pemasok' => 'PT Anugrah Medika Distribusi',
                'items' => [
                    ['batch' => 'B2607-B', 'kode_obat' => 'OBT007', 'jumlah' => 55],
                    ['batch' => 'B2610-A', 'kode_obat' => 'OBT010', 'jumlah' => 45],
                    ['batch' => 'B2611-A', 'kode_obat' => 'OBT011', 'jumlah' => 30],
                    ['batch' => 'B2612-A', 'kode_obat' => 'OBT012', 'jumlah' => 40],
                    ['batch' => 'B2613-A', 'kode_obat' => 'OBT013', 'jumlah' => 120],
                ],
            ],
            [
                'no_transaksi' => 'IN-MOCK-004',
                'days_ago' => 4,
                'pemasok' => 'PT Bina Sanjaya Farma',
                'items' => [
                    ['batch' => 'B2614-A', 'kode_obat' => 'OBT014', 'jumlah' => 28],
                    ['batch' => 'B2615-A', 'kode_obat' => 'OBT015', 'jumlah' => 24],
                    ['batch' => 'B2616-A', 'kode_obat' => 'OBT016', 'jumlah' => 10],
                    ['batch' => 'B2617-A', 'kode_obat' => 'OBT017', 'jumlah' => 12],
                ],
            ],
            [
                'no_transaksi' => 'IN-MOCK-005',
                'days_ago' => 2,
                'pemasok' => 'CV Sentosa Alkes & Obat',
                'items' => [
                    ['batch' => 'B2618-B', 'kode_obat' => 'OBT018', 'jumlah' => 35],
                    ['batch' => 'B2619-A', 'kode_obat' => 'OBT019', 'jumlah' => 4],
                    ['batch' => 'B2620-A', 'kode_obat' => 'OBT020', 'jumlah' => 30],
                ],
            ],
        ];

        foreach ($receipts as $receipt) {
            if (ObatMasuk::query()->where('no_transaksi', $receipt['no_transaksi'])->exists()) {
                continue;
            }

            $header = ObatMasuk::create([
                'no_transaksi' => $receipt['no_transaksi'],
                'tanggal' => now()->subDays($receipt['days_ago'])->setTime(9, 30),
                'id_pemasok' => $pemasokMap[$receipt['pemasok']]->id_pemasok,
                'id_pengguna' => $gudang->id_pengguna,
            ]);

            foreach ($receipt['items'] as $item) {
                DetailObatMasuk::create([
                    'id_masuk' => $header->id_masuk,
                    'id_batch' => $batchMap[$item['batch']]->id_batch,
                    'jumlah' => $item['jumlah'],
                    'harga_beli' => $obatMap[$item['kode_obat']]->harga_beli,
                ]);
            }
        }
    }

    /**
     * @param  array<string, Obat>  $obatMap
     * @param  array<string, BatchObat>  $batchMap
     */
    private function seedObatKeluar(
        array $obatMap,
        array $batchMap,
        Pengguna $kasir,
        Pengguna $gudang
    ): void {
        $outgoingList = [
            [
                'no_transaksi' => 'OUT-MOCK-001',
                'days_ago' => 6,
                'hour' => 10,
                'tujuan' => 'penjualan',
                'actor' => $kasir,
                'items' => [
                    ['batch' => 'B2601-A', 'kode_obat' => 'OBT001', 'jumlah' => 5, 'priced' => true],
                    ['batch' => 'B2604-A', 'kode_obat' => 'OBT004', 'jumlah' => 10, 'priced' => true],
                    ['batch' => 'B2611-A', 'kode_obat' => 'OBT011', 'jumlah' => 4, 'priced' => true],
                ],
            ],
            [
                'no_transaksi' => 'OUT-MOCK-002',
                'days_ago' => 4,
                'hour' => 14,
                'tujuan' => 'penjualan',
                'actor' => $kasir,
                'items' => [
                    ['batch' => 'B2602-A', 'kode_obat' => 'OBT002', 'jumlah' => 4, 'priced' => true],
                    ['batch' => 'B2605-A', 'kode_obat' => 'OBT005', 'jumlah' => 6, 'priced' => true],
                    ['batch' => 'B2615-A', 'kode_obat' => 'OBT015', 'jumlah' => 4, 'priced' => true],
                    ['batch' => 'B2617-A', 'kode_obat' => 'OBT017', 'jumlah' => 4, 'priced' => true],
                ],
            ],
            [
                'no_transaksi' => 'OUT-MOCK-003',
                'days_ago' => 3,
                'hour' => 16,
                'tujuan' => 'penjualan',
                'actor' => $kasir,
                'items' => [
                    ['batch' => 'B2606-A', 'kode_obat' => 'OBT006', 'jumlah' => 8, 'priced' => true],
                    ['batch' => 'B2607-A', 'kode_obat' => 'OBT007', 'jumlah' => 5, 'priced' => true],
                    ['batch' => 'B2613-A', 'kode_obat' => 'OBT013', 'jumlah' => 15, 'priced' => true],
                ],
            ],
            [
                'no_transaksi' => 'OUT-MOCK-004',
                'days_ago' => 1,
                'hour' => 11,
                'tujuan' => 'penjualan',
                'actor' => $kasir,
                'items' => [
                    ['batch' => 'B2608-A', 'kode_obat' => 'OBT008', 'jumlah' => 10, 'priced' => true],
                    ['batch' => 'B2609-A', 'kode_obat' => 'OBT009', 'jumlah' => 5, 'priced' => true],
                    ['batch' => 'B2610-A', 'kode_obat' => 'OBT010', 'jumlah' => 3, 'priced' => true],
                    ['batch' => 'B2616-A', 'kode_obat' => 'OBT016', 'jumlah' => 4, 'priced' => true],
                    ['batch' => 'B2619-A', 'kode_obat' => 'OBT019', 'jumlah' => 1, 'priced' => true],
                ],
            ],
            [
                'no_transaksi' => 'OUT-MOCK-005',
                'days_ago' => 2,
                'hour' => 15,
                'tujuan' => 'rusak',
                'actor' => $gudang,
                'items' => [
                    ['batch' => 'B2614-A', 'kode_obat' => 'OBT014', 'jumlah' => 3, 'priced' => false],
                ],
            ],
            [
                'no_transaksi' => 'OUT-MOCK-006',
                'days_ago' => 1,
                'hour' => 17,
                'tujuan' => 'kedaluwarsa',
                'actor' => $gudang,
                'items' => [
                    ['batch' => 'B2618-A', 'kode_obat' => 'OBT018', 'jumlah' => 10, 'priced' => false],
                ],
            ],
        ];

        foreach ($outgoingList as $outgoing) {
            if (ObatKeluar::query()->where('no_transaksi', $outgoing['no_transaksi'])->exists()) {
                continue;
            }

            $header = ObatKeluar::create([
                'no_transaksi' => $outgoing['no_transaksi'],
                'tanggal' => now()->subDays($outgoing['days_ago'])->setTime($outgoing['hour'], 15),
                'tujuan_pengeluaran' => $outgoing['tujuan'],
                'id_pengguna' => $outgoing['actor']->id_pengguna,
            ]);

            foreach ($outgoing['items'] as $item) {
                DetailObatKeluar::create([
                    'id_keluar' => $header->id_keluar,
                    'id_batch' => $batchMap[$item['batch']]->id_batch,
                    'jumlah' => $item['jumlah'],
                    'harga_jual' => $item['priced'] ? $obatMap[$item['kode_obat']]->harga_jual : null,
                ]);
            }
        }
    }

    /**
     * @param  array<string, BatchObat>  $batchMap
     */
    private function seedKoreksiStok(
        array $batchMap,
        Pengguna $gudang,
        Pengguna $apoteker
    ): void {
        $corrections = [
            [
                'batch' => 'B2611-A',
                'jumlah_baru' => 24,
                'alasan' => '[MOCK] Stock opname: 2 botol Vitamin C penyok saat penyimpanan',
                'days_ago' => 3,
                'status' => 'disetujui',
            ],
            [
                'batch' => 'B2608-A',
                'jumlah_baru' => 78,
                'alasan' => '[MOCK] Selisih hitung rak Metformin belum terverifikasi',
                'days_ago' => 2,
                'status' => 'ditolak',
            ],
            [
                'batch' => 'B2620-A',
                'jumlah_baru' => 28,
                'alasan' => '[MOCK] Pengajuan opname rutin Betadine 60ml (2 botol rusak segel)',
                'days_ago' => 0,
                'status' => 'diajukan',
            ],
        ];

        foreach ($corrections as $item) {
            $batch = $batchMap[$item['batch']];

            $exists = KoreksiStok::query()
                ->where('id_batch', $batch->id_batch)
                ->where('alasan', $item['alasan'])
                ->exists();

            if ($exists) {
                continue;
            }

            $submittedAt = now()->subDays($item['days_ago'])->setTime(13, 0);

            $koreksi = KoreksiStok::create([
                'id_batch' => $batch->id_batch,
                'jumlah_baru' => $item['jumlah_baru'],
                'alasan' => $item['alasan'],
                'diajukan_oleh' => $gudang->id_pengguna,
                'tgl_pengajuan' => $submittedAt,
                'status' => 'diajukan',
                'disetujui_oleh' => null,
                'tgl_persetujuan' => null,
            ]);

            if ($item['status'] !== 'diajukan') {
                $koreksi->update([
                    'status' => $item['status'],
                    'disetujui_oleh' => $apoteker->id_pengguna,
                    'tgl_persetujuan' => $submittedAt->copy()->addHours(2),
                ]);
            }
        }
    }

    /**
     * @param  array<int, string>  $preferredUsernames
     */
    private function resolveActor(string $roleName, array $preferredUsernames): Pengguna
    {
        foreach ($preferredUsernames as $username) {
            $user = Pengguna::query()->where('username', $username)->first();
            if ($user !== null) {
                return $user;
            }
        }

        $fallback = Pengguna::query()
            ->whereHas('peran', fn ($query) => $query->where('nama_peran', $roleName))
            ->first();

        if ($fallback === null) {
            throw new RuntimeException("Pengguna dengan peran '{$roleName}' tidak ditemukan.");
        }

        return $fallback;
    }
}
