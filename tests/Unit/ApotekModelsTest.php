<?php

namespace Tests\Unit;

use App\Models\BatchObat;
use App\Models\DetailObatKeluar;
use App\Models\DetailObatMasuk;
use App\Models\IzinAkses;
use App\Models\KoreksiStok;
use App\Models\LogAktivitas;
use App\Models\LokasiPenyimpanan;
use App\Models\Obat;
use App\Models\ObatKeluar;
use App\Models\ObatMasuk;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\PengujianHakAkses;
use App\Models\Peran;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

class ApotekModelsTest extends TestCase
{
    public function test_apotek_models_use_their_schema_tables_keys_and_no_automatic_timestamps(): void
    {
        $models = [
            Peran::class => ['peran', 'id_peran'],
            Pengguna::class => ['pengguna', 'id_pengguna'],
            IzinAkses::class => ['izin_akses', 'id_izin'],
            LokasiPenyimpanan::class => ['lokasi_penyimpanan', 'id_lokasi'],
            Obat::class => ['obat', 'id_obat'],
            Pemasok::class => ['pemasok', 'id_pemasok'],
            BatchObat::class => ['batch_obat', 'id_batch'],
            ObatMasuk::class => ['obat_masuk', 'id_masuk'],
            DetailObatMasuk::class => ['detail_obat_masuk', 'id_detail_masuk'],
            ObatKeluar::class => ['obat_keluar', 'id_keluar'],
            DetailObatKeluar::class => ['detail_obat_keluar', 'id_detail_keluar'],
            KoreksiStok::class => ['koreksi_stok', 'id_koreksi'],
            LogAktivitas::class => ['log_aktivitas', 'id_log'],
            PengujianHakAkses::class => ['pengujian_hak_akses', 'id_uji'],
        ];

        foreach ($models as $modelClass => [$table, $primaryKey]) {
            $model = new $modelClass();

            $this->assertSame($table, $model->getTable(), $modelClass);
            $this->assertSame($primaryKey, $model->getKeyName(), $modelClass);
            $this->assertFalse($model->usesTimestamps(), $modelClass);
        }
    }

    public function test_apotek_relations_use_the_schema_foreign_keys(): void
    {
        $relations = [
            [(new Peran())->pengguna(), HasMany::class, 'id_peran'],
            [(new Peran())->izinAkses(), HasMany::class, 'id_peran'],
            [(new Pengguna())->peran(), BelongsTo::class, 'id_peran'],
            [(new Pengguna())->obatMasuk(), HasMany::class, 'id_pengguna'],
            [(new Pengguna())->obatKeluar(), HasMany::class, 'id_pengguna'],
            [(new Pengguna())->koreksiDiajukan(), HasMany::class, 'diajukan_oleh'],
            [(new Pengguna())->koreksiDisetujui(), HasMany::class, 'disetujui_oleh'],
            [(new Pengguna())->logAktivitas(), HasMany::class, 'id_pengguna'],
            [(new LokasiPenyimpanan())->batchObat(), HasMany::class, 'id_lokasi'],
            [(new Obat())->batchObat(), HasMany::class, 'id_obat'],
            [(new Pemasok())->obatMasuk(), HasMany::class, 'id_pemasok'],
            [(new BatchObat())->obat(), BelongsTo::class, 'id_obat'],
            [(new BatchObat())->lokasiPenyimpanan(), BelongsTo::class, 'id_lokasi'],
            [(new BatchObat())->detailObatMasuk(), HasMany::class, 'id_batch'],
            [(new BatchObat())->detailObatKeluar(), HasMany::class, 'id_batch'],
            [(new BatchObat())->koreksiStok(), HasMany::class, 'id_batch'],
            [(new ObatMasuk())->pemasok(), BelongsTo::class, 'id_pemasok'],
            [(new ObatMasuk())->pengguna(), BelongsTo::class, 'id_pengguna'],
            [(new ObatMasuk())->detailObatMasuk(), HasMany::class, 'id_masuk'],
            [(new DetailObatMasuk())->obatMasuk(), BelongsTo::class, 'id_masuk'],
            [(new DetailObatMasuk())->batchObat(), BelongsTo::class, 'id_batch'],
            [(new ObatKeluar())->pengguna(), BelongsTo::class, 'id_pengguna'],
            [(new ObatKeluar())->detailObatKeluar(), HasMany::class, 'id_keluar'],
            [(new DetailObatKeluar())->obatKeluar(), BelongsTo::class, 'id_keluar'],
            [(new DetailObatKeluar())->batchObat(), BelongsTo::class, 'id_batch'],
            [(new KoreksiStok())->batchObat(), BelongsTo::class, 'id_batch'],
            [(new KoreksiStok())->pengaju(), BelongsTo::class, 'diajukan_oleh'],
            [(new KoreksiStok())->penyetuju(), BelongsTo::class, 'disetujui_oleh'],
            [(new LogAktivitas())->pengguna(), BelongsTo::class, 'id_pengguna'],
        ];

        foreach ($relations as [$relation, $expectedType, $foreignKey]) {
            $this->assertInstanceOf($expectedType, $relation);
            $this->assertSame($foreignKey, $relation->getForeignKeyName());
        }
    }

    public function test_models_cast_schema_values_to_their_expected_types(): void
    {
        $casts = [
            Obat::class => [
                'harga_beli' => 'decimal:2',
                'harga_jual' => 'decimal:2',
                'stok_minimum' => 'integer',
            ],
            BatchObat::class => [
                'tanggal_kedaluwarsa' => 'date',
                'jumlah_stok' => 'integer',
            ],
            ObatMasuk::class => ['tanggal' => 'datetime'],
            DetailObatMasuk::class => [
                'jumlah' => 'integer',
                'harga_beli' => 'decimal:2',
            ],
            ObatKeluar::class => ['tanggal' => 'datetime'],
            DetailObatKeluar::class => [
                'jumlah' => 'integer',
                'harga_jual' => 'decimal:2',
            ],
            KoreksiStok::class => [
                'jumlah_baru' => 'integer',
                'tgl_pengajuan' => 'datetime',
                'tgl_persetujuan' => 'datetime',
            ],
            LogAktivitas::class => ['waktu' => 'datetime'],
            PengujianHakAkses::class => ['tanggal_uji' => 'datetime'],
            Pengguna::class => ['created_at' => 'datetime'],
        ];

        foreach ($casts as $modelClass => $expectedCasts) {
            $modelCasts = (new $modelClass())->getCasts();

            foreach ($expectedCasts as $attribute => $cast) {
                $this->assertSame($cast, $modelCasts[$attribute], $modelClass . '.' . $attribute);
            }
        }
    }

    public function test_pengguna_hides_legacy_credential_fields(): void
    {
        $pengguna = new Pengguna();

        $this->assertContains('password_hash', $pengguna->getHidden());
        $this->assertContains('salt', $pengguna->getHidden());
    }
}
