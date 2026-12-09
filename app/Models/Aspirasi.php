<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aspirasi extends Model
{
    protected $table = 'aspirasi';

    protected $fillable = [
        'nomor', 'anggota_id', 'kategori', 'judul', 'isi',
        'anonim', 'status', 'dibuat_pada',
    ];

    protected $casts = [
        'anonim' => 'boolean',
        'dibuat_pada' => 'datetime',
    ];

    /**
     * Pemetaan warna badge kategori terpusat (konsisten per kategori).
     */
    public const KATEGORI_BADGE_CLASS = [
        'Akademik' => 'badge-cat-akademik',
        'Fasilitas' => 'badge-cat-fasilitas',
        'Kegiatan' => 'badge-cat-kegiatan',
        'Kepengurusan' => 'badge-cat-kepengurusan',
        'Lainnya' => 'badge-cat-lainnya',
    ];

    /**
     * Pemetaan warna badge status terpusat (berbeda dari warna kategori).
     */
    public const STATUS_BADGE_CLASS = [
        'Baru' => 'badge-st-baru',
        'Diproses' => 'badge-st-diproses',
        'Selesai' => 'badge-st-selesai',
    ];

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    public function tanggapan(): HasMany
    {
        return $this->hasMany(TanggapanAspirasi::class, 'aspirasi_id')->orderBy('dibuat_pada');
    }

    public function namaPengirimAman(): string
    {
        if ($this->anonim) {
            return 'Anonim (Identitas Disembunyikan)';
        }
        return $this->anggota ? ($this->anggota->nama . ' (' . $this->anggota->nim . ')') : 'Anggota';
    }

    public function kategoriBadgeClass(): string
    {
        return self::KATEGORI_BADGE_CLASS[$this->kategori] ?? 'badge-cat-lainnya';
    }

    public function statusBadgeClass(): string
    {
        return self::STATUS_BADGE_CLASS[$this->status] ?? 'badge-st-baru';
    }
}
