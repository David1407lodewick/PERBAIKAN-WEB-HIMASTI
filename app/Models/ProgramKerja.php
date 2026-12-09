<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class ProgramKerja extends Model
{
    use HasPublicImage;

    protected $table = 'program_kerja';

    protected string $imageAttribute = 'gambar';

    protected $appends = ['image_url'];

    protected $fillable = [
        'divisi_id', 'nama', 'penanggung_jawab', 'deskripsi', 'gambar',
        'tanggal_mulai', 'tanggal_selesai', 'status',
        'file_proposal', 'file_lpj', 'status_tinjauan',
        'catatan_tinjauan', 'ditinjau_oleh',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function peninjau(): BelongsTo
    {
        return $this->belongsTo(AkunPengurus::class, 'ditinjau_oleh');
    }

    public function lpjTerlambat(): bool
    {
        if ($this->status !== 'Selesai' || ! empty($this->file_lpj) || ! $this->tanggal_selesai) {
            return false;
        }
        return $this->tanggal_selesai->copy()->addDays(14)->isPast();
    }

    public function hariTerlambatLpj(): int
    {
        if (! $this->lpjTerlambat() || ! $this->tanggal_selesai) {
            return 0;
        }
        $batas = $this->tanggal_selesai->copy()->addDays(14)->startOfDay();
        return max(1, (int) $batas->diffInDays(Carbon::today()));
    }
}
