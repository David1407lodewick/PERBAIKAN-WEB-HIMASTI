<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Periode extends Model
{
    protected $table = 'periode';

    protected $fillable = ['nama', 'tahun_mulai', 'tahun_selesai', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function divisi(): HasMany
    {
        return $this->hasMany(Divisi::class, 'periode_id');
    }

    public function pengurus(): HasMany
    {
        return $this->hasMany(Pengurus::class, 'periode_id')->orderBy('urutan');
    }

    public function adalahArsip(): bool
    {
        return ! $this->aktif;
    }
}
