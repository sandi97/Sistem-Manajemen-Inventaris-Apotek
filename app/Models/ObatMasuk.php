<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ObatMasuk extends Model
{
    protected $table = 'obat_masuk';

    protected $primaryKey = 'id_masuk';

    public $timestamps = false;

    protected $fillable = [
        'no_transaksi',
        'tanggal',
        'id_pemasok',
        'id_pengguna',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function pemasok(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class, 'id_pemasok', 'id_pemasok');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function detailObatMasuk(): HasMany
    {
        return $this->hasMany(DetailObatMasuk::class, 'id_masuk', 'id_masuk');
    }
}
