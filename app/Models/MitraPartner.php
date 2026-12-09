<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;

class MitraPartner extends Model
{
    use HasPublicImage;

    protected $table = 'mitra_partner';

    protected string $imageAttribute = 'logo';

    protected $appends = ['image_url'];

    protected $fillable = [
        'nama_instansi',
        'kategori',
        'logo',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];
}
