<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailObatKeluar extends Model
{
    protected $table = 'detail_obat_keluar';

    protected $primaryKey = 'id_detail_keluar';

    public $timestamps = false;

    protected $fillable = [
        'id_keluar',
        'id_batch',
        'jumlah',
        'harga_jual',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_jual' => 'decimal:2',
    ];

    public function obatKeluar(): BelongsTo
    {
        return $this->belongsTo(ObatKeluar::class, 'id_keluar', 'id_keluar');
    }

    public function batchObat(): BelongsTo
    {
        return $this->belongsTo(BatchObat::class, 'id_batch', 'id_batch');
    }
}
