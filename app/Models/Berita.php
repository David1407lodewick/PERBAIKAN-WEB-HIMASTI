<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Berita extends Model
{
    use HasPublicImage;

    protected $table = 'berita';

    protected string $imageAttribute = 'gambar';

    protected $appends = ['image_url'];

    protected $fillable = [
        'divisi_id', 'penulis_id', 'judul', 'isi', 'gambar', 'status', 'tanggal_terbit',
    ];

    protected $casts = ['tanggal_terbit' => 'date'];

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(AkunPengurus::class, 'penulis_id');
    }

    public function gambarUrl(): ?string
    {
        return $this->image_url;
    }
}
