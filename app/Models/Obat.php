<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    protected $table = 'obat';

    protected $primaryKey = 'id_obat';

    public $timestamps = false;

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'jenis_obat',
        'satuan',
        'deskripsi',
        'harga_beli',
        'harga_jual',
        'stok_minimum',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'stok_minimum' => 'integer',
    ];

    public function batchObat(): HasMany
    {
        return $this->hasMany(BatchObat::class, 'id_obat', 'id_obat');
    }
}
