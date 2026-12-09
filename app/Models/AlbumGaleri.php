<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AlbumGaleri extends Model
{
    protected $table = 'album_galeri';

    protected $fillable = ['divisi_id', 'judul', 'tanggal_kegiatan'];

    protected $casts = ['tanggal_kegiatan' => 'date'];

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function foto(): HasMany
    {
        return $this->hasMany(FotoGaleri::class, 'album_id');
    }
}
