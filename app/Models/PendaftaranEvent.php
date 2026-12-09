<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranEvent extends Model
{
    protected $table = 'pendaftaran_event';

    protected $fillable = [
        'nomor', 'event_id', 'anggota_id', 'nama', 'email', 'no_hp',
        'instansi', 'status', 'bukti_bayar', 'alasan_tolak',
        'diverifikasi_oleh', 'dibuat_pada',
    ];

    protected $casts = [
        'dibuat_pada' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(EventKegiatan::class, 'event_id');
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(AkunPengurus::class, 'diverifikasi_oleh');
    }
}
