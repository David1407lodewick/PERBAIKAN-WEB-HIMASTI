<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoGaleri extends Model
{
    use HasPublicImage;

    protected $table = 'foto_galeri';

    protected string $imageAttribute = 'file';

    protected $appends = ['image_url'];

    protected $fillable = ['album_id', 'file', 'keterangan'];

    public function album(): BelongsTo
    {
        return $this->belongsTo(AlbumGaleri::class, 'album_id');
    }
}
