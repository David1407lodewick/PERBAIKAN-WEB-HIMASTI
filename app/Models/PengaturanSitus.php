<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Model;

class PengaturanSitus extends Model
{
    use HasPublicImage;

    protected $table = 'pengaturan_situs';

    protected string $imageAttribute = 'logo';

    protected $appends = ['image_url'];

    protected $fillable = [
        'nama_situs', 'logo', 'tentang', 'visi', 'misi',
        'email', 'no_whatsapp', 'no_whatsapp_store', 'instagram',
    ];

    public static function aktif(): self
    {
        return static::first() ?? new static([
            'nama_situs' => 'HIMASTI IT Del',
            'logo' => 'img/himasti-logo.png',
            'email' => null,
            'no_whatsapp' => null,
            'no_whatsapp_store' => null,
            'instagram' => null,
        ]);
    }
}
