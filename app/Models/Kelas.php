<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = ['kode', 'nama', 'angkatan', 'aktif', 'urutan'];

    protected $casts = [
        'angkatan' => 'integer',
        'aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    public function pembayaranKas(): HasMany
    {
        return $this->hasMany(PembayaranKasKelas::class, 'kelas_id');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(Anggota::class, 'kelas_id');
    }
}
