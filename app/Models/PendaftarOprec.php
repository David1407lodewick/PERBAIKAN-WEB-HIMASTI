<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftarOprec extends Model
{
    protected $table = 'pendaftar_oprec';

    protected $fillable = [
        'periode_oprec_id', 'anggota_id', 'divisi_pilihan_id',
        'alasan', 'status', 'catatan',
    ];

    public function periodeOprec(): BelongsTo
    {
        return $this->belongsTo(PeriodeOprec::class, 'periode_oprec_id');
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    public function divisiPilihan(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'divisi_pilihan_id');
    }
}
