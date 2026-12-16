<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LokasiPenyimpanan extends Model
{
    protected $table = 'lokasi_penyimpanan';

    protected $primaryKey = 'id_lokasi';

    public $timestamps = false;

    protected $fillable = [
        'kode_lokasi',
        'nama_lokasi',
        'keterangan',
    ];

    public function batchObat(): HasMany
    {
        return $this->hasMany(BatchObat::class, 'id_lokasi', 'id_lokasi');
    }
}
