<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventKegiatan extends Model
{
    use HasPublicImage;

    protected $table = 'event';

    protected string $imageAttribute = 'poster';

    protected $appends = ['image_url'];

    protected $fillable = [
        'divisi_id', 'judul', 'deskripsi', 'tanggal', 'waktu', 'tempat',
        'poster', 'status', 'pendaftaran_dibuka', 'sasaran_peserta',
        'kuota', 'batas_daftar', 'biaya', 'info_pembayaran',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'batas_daftar' => 'date',
        'pendaftaran_dibuka' => 'boolean',
        'kuota' => 'integer',
        'biaya' => 'integer',
    ];

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function pendaftar(): HasMany
    {
        return $this->hasMany(PendaftaranEvent::class, 'event_id');
    }

    public function jumlahTerpakai(): int
    {
        return $this->pendaftar()
            ->whereNotIn('status', ['Ditolak', 'Dibatalkan'])
            ->count();
    }

    public function sisaKuota(): int
    {
        return max(0, (int) $this->kuota - $this->jumlahTerpakai());
    }

    public function pendaftaranMasihDibuka(): bool
    {
        if ($this->status !== 'Terbit' || ! $this->pendaftaran_dibuka) {
            return false;
        }
        if ($this->batas_daftar && $this->batas_daftar->endOfDay()->isPast()) {
            return false;
        }
        return $this->sisaKuota() > 0;
    }

    public function sudahSelesai(): bool
    {
        return $this->tanggal && $this->tanggal->endOfDay()->isPast();
    }
}
