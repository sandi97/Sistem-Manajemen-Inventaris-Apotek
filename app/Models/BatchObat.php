<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BatchObat extends Model
{
    protected $table = 'batch_obat';

    protected $primaryKey = 'id_batch';

    public $timestamps = false;

    protected $fillable = [
        'nomor_batch',
        'id_obat',
        'tanggal_kedaluwarsa',
        'id_lokasi',
        'jumlah_stok',
    ];

    protected $casts = [
        'tanggal_kedaluwarsa' => 'date',
        'jumlah_stok' => 'integer',
    ];

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat');
    }

    public function lokasiPenyimpanan(): BelongsTo
    {
        return $this->belongsTo(LokasiPenyimpanan::class, 'id_lokasi', 'id_lokasi');
    }

    public function detailObatMasuk(): HasMany
    {
        return $this->hasMany(DetailObatMasuk::class, 'id_batch', 'id_batch');
    }

    public function detailObatKeluar(): HasMany
    {
        return $this->hasMany(DetailObatKeluar::class, 'id_batch', 'id_batch');
    }

    public function koreksiStok(): HasMany
    {
        return $this->hasMany(KoreksiStok::class, 'id_batch', 'id_batch');
    }
}
