<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KoreksiStok extends Model
{
    protected $table = 'koreksi_stok';

    protected $primaryKey = 'id_koreksi';

    public $timestamps = false;

    protected $fillable = [
        'id_batch',
        'jumlah_baru',
        'alasan',
        'diajukan_oleh',
        'tgl_pengajuan',
        'status',
        'disetujui_oleh',
        'tgl_persetujuan',
    ];

    protected $casts = [
        'jumlah_baru' => 'integer',
        'tgl_pengajuan' => 'datetime',
        'tgl_persetujuan' => 'datetime',
    ];

    public function batchObat(): BelongsTo
    {
        return $this->belongsTo(BatchObat::class, 'id_batch', 'id_batch');
    }

    public function pengaju(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'diajukan_oleh', 'id_pengguna');
    }

    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'disetujui_oleh', 'id_pengguna');
    }
}
