<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengujianHakAkses extends Model
{
    protected $table = 'pengujian_hak_akses';

    protected $primaryKey = 'id_uji';

    public $timestamps = false;

    protected $fillable = [
        'akun_atau_peran',
        'objek_pengujian',
        'tindakan',
        'hasil_diharapkan',
        'hasil_aktual',
        'status_pengujian',
        'tanggal_uji',
    ];

    protected $casts = [
        'tanggal_uji' => 'datetime',
    ];
}
