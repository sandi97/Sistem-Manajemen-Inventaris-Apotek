<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IzinAkses extends Model
{
    protected $table = 'izin_akses';

    protected $primaryKey = 'id_izin';

    public $timestamps = false;

    protected $fillable = [
        'id_peran',
        'objek',
        'tindakan',
        'catatan',
    ];

    public function peran(): BelongsTo
    {
        return $this->belongsTo(Peran::class, 'id_peran', 'id_peran');
    }
}
