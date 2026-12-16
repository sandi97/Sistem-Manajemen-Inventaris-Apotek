<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ObatKeluar extends Model
{
    protected $table = 'obat_keluar';

    protected $primaryKey = 'id_keluar';

    public $timestamps = false;

    protected $fillable = [
        'no_transaksi',
        'tanggal',
        'tujuan_pengeluaran',
        'id_pengguna',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function detailObatKeluar(): HasMany
    {
        return $this->hasMany(DetailObatKeluar::class, 'id_keluar', 'id_keluar');
    }
}
