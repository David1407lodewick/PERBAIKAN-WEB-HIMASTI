<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilRapat extends Model
{
    protected $table = 'hasil_rapat';

    protected $fillable = [
        'judul', 'jenis', 'divisi_id', 'tanggal', 'jumlah_peserta',
        'ringkasan', 'status', 'diunggah_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah_peserta' => 'integer',
    ];

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(AkunPengurus::class, 'diunggah_oleh');
    }
}
