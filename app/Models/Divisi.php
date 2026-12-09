<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Divisi extends Model
{
    use HasPublicImage;

    protected $table = 'divisi';

    protected string $imageAttribute = 'foto';

    protected $appends = ['image_url'];

    protected $fillable = ['periode_id', 'nama', 'deskripsi', 'foto', 'pengelola_akademik'];

    protected $casts = ['pengelola_akademik' => 'boolean'];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }

    public function pengurus(): HasMany
    {
        return $this->hasMany(Pengurus::class, 'divisi_id')->orderBy('urutan');
    }

    public function programKerja(): HasMany
    {
        return $this->hasMany(ProgramKerja::class, 'divisi_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(EventKegiatan::class, 'divisi_id');
    }
}
