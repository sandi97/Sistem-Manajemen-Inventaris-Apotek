<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemasok extends Model
{
    protected $table = 'pemasok';

    protected $primaryKey = 'id_pemasok';

    public $timestamps = false;

    protected $fillable = [
        'nama_pemasok',
        'alamat',
        'telepon',
        'email',
    ];

    public function obatMasuk(): HasMany
    {
        return $this->hasMany(ObatMasuk::class, 'id_pemasok', 'id_pemasok');
    }
}
