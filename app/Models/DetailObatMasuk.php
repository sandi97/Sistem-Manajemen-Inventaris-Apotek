<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailObatMasuk extends Model
{
    protected $table = 'detail_obat_masuk';

    protected $primaryKey = 'id_detail_masuk';

    public $timestamps = false;

    protected $fillable = [
        'id_masuk',
        'id_batch',
        'jumlah',
        'harga_beli',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_beli' => 'decimal:2',
    ];

    public function obatMasuk(): BelongsTo
    {
        return $this->belongsTo(ObatMasuk::class, 'id_masuk', 'id_masuk');
    }

    public function batchObat(): BelongsTo
    {
        return $this->belongsTo(BatchObat::class, 'id_batch', 'id_batch');
    }
}
