<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    public $timestamps = false;

    protected $fillable = [
        'nama_pengguna',
        'username',
        'email',
        'no_hp',
        'foto',
        'password_hash',
        'salt',
        'id_peran',
        'status_akun',
        'created_at',
    ];

    protected $hidden = [
        'password_hash',
        'salt',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function getAuthPassword(): string
    {
        return (string) $this->password_hash;
    }

    public function peran(): BelongsTo
    {
        return $this->belongsTo(Peran::class, 'id_peran', 'id_peran');
    }

    public function obatMasuk(): HasMany
    {
        return $this->hasMany(ObatMasuk::class, 'id_pengguna', 'id_pengguna');
    }

    public function obatKeluar(): HasMany
    {
        return $this->hasMany(ObatKeluar::class, 'id_pengguna', 'id_pengguna');
    }

    public function koreksiDiajukan(): HasMany
    {
        return $this->hasMany(KoreksiStok::class, 'diajukan_oleh', 'id_pengguna');
    }

    public function koreksiDisetujui(): HasMany
    {
        return $this->hasMany(KoreksiStok::class, 'disetujui_oleh', 'id_pengguna');
    }

    public function logAktivitas(): HasMany
    {
        return $this->hasMany(LogAktivitas::class, 'id_pengguna', 'id_pengguna');
    }
}
