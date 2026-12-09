<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;

class BannerBeranda extends Model
{
    use HasPublicImage;

    protected $table = 'banner';

    protected string $imageAttribute = 'gambar';

    protected $appends = ['image_url'];

    protected $fillable = ['judul', 'gambar', 'tautan', 'tampil_mulai', 'tampil_sampai', 'urutan'];

    protected $casts = [
        'tampil_mulai' => 'date',
        'tampil_sampai' => 'date',
        'urutan' => 'integer',
    ];
}
