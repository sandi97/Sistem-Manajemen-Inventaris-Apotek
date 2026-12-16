<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peran extends Model
{
    protected $table = 'peran';

    protected $primaryKey = 'id_peran';

    public $timestamps = false;

    protected $fillable = [
        'nama_peran',
        'keterangan',
    ];

    public function pengguna(): HasMany
    {
        return $this->hasMany(Pengguna::class, 'id_peran', 'id_peran');
    }

    public function izinAkses(): HasMany
    {
        return $this->hasMany(IzinAkses::class, 'id_peran', 'id_peran');
    }
}
