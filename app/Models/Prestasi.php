<?php

namespace App\Models;

use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Prestasi extends Model
{
    protected $table = 'prestasi';

    protected $fillable = [
        'anggota_id', 'nama_mahasiswa', 'nama_lomba', 'capaian', 'kategori', 'penyelenggara',
        'tingkat', 'tanggal', 'bukti', 'foto', 'link_bukti', 'ringkasan', 'detail',
        'status', 'alasan_tolak', 'diverifikasi_oleh',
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

    public function isImageBukti(): bool
    {
        if (empty($this->bukti)) {
            return false;
        }
        $ext = strtolower(pathinfo($this->bukti, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
    }

    public function publicImageUrl(): ?string
    {
        if (! empty($this->foto)) {
            $url = ImageUploadService::resolveUrl($this->foto);
            if ($url) {
                return $url;
            }
        }

        if ($this->status === 'Disetujui' && $this->isImageBukti() && Storage::disk('local')->exists($this->bukti)) {
            return route('prestasi.gambar', $this);
        }

        return null;
    }
}
