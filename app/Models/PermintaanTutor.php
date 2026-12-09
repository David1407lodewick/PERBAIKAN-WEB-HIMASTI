<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanTutor extends Model
{
    protected $table = 'permintaan_tutor';

    protected $fillable = [
        'anggota_id', 'mata_kuliah', 'topik', 'waktu_luang', 'mode',
        'status', 'tutor_id', 'jadwal', 'tempat_atau_tautan',
        'alasan_tolak', 'ditangani_oleh', 'isi_pengumuman', 'diumumkan_pada',
    ];

    protected $casts = ['diumumkan_pada' => 'datetime'];

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'tutor_id');
    }

    public function penangan(): BelongsTo
    {
        return $this->belongsTo(AkunPengurus::class, 'ditangani_oleh');
    }

    /**
     * BR-10: Pengumuman tutor sebaya hanya dapat dibuat untuk permintaan berstatus Disetujui.
     */
    public function bolehBuatPengumuman(): bool
    {
        return $this->status === 'Disetujui';
    }
}
