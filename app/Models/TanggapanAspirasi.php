<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TanggapanAspirasi extends Model
{
    protected $table = 'tanggapan_aspirasi';

    protected $fillable = ['aspirasi_id', 'akun_id', 'isi', 'dibuat_pada'];

    protected $casts = ['dibuat_pada' => 'datetime'];

    public function aspirasi(): BelongsTo
    {
        return $this->belongsTo(Aspirasi::class, 'aspirasi_id');
    }

    public function akun(): BelongsTo
    {
        return $this->belongsTo(AkunPengurus::class, 'akun_id');
    }
}
