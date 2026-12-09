<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prestasi extends Model
{
    protected $table = 'prestasi';

    protected $fillable = [
        'anggota_id', 'nama_mahasiswa', 'nama_lomba', 'capaian', 'penyelenggara',
        'tingkat', 'tanggal', 'bukti', 'link_bukti', 'status', 'alasan_tolak', 'diverifikasi_oleh',
    ];

    protected $casts = ['tanggal' => 'date'];

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(AkunPengurus::class, 'diverifikasi_oleh');
    }

    public function namaPeraih(): string
    {
        return $this->anggota?->nama ?: ($this->nama_mahasiswa ?: 'Mahasiswa S1 Informatika');
    }
}
