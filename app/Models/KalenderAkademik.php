<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KalenderAkademik extends Model
{
    protected $table = 'kalender_akademik';

    protected $fillable = [
        'judul', 'jenis', 'tanggal_mulai', 'tanggal_selesai', 'keterangan', 'dibuat_oleh',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(AkunPengurus::class, 'dibuat_oleh');
    }
}
