<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengurus extends Model
{
    use HasPublicImage;

    protected $table = 'pengurus';

    protected string $imageAttribute = 'foto';

    protected $appends = ['image_url'];

    protected $fillable = ['periode_id', 'divisi_id', 'nama', 'jabatan', 'foto', 'urutan'];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }
}
