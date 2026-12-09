<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankSoal extends Model
{
    protected $table = 'bank_soal';

    protected $fillable = [
        'mata_kuliah', 'semester', 'tahun', 'file', 'status',
        'alasan_tolak', 'pengunggah_anggota_id', 'disetujui_oleh',
    ];

    protected $casts = [
        'semester' => 'integer',
        'tahun' => 'integer',
    ];

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'pengunggah_anggota_id');
    }

    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(AkunPengurus::class, 'disetujui_oleh');
    }
}
