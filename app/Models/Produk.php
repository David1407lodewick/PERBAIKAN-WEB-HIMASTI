<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasPublicImage;

    protected $table = 'produk';

    protected string $imageAttribute = 'foto';

    protected $appends = ['image_url'];

    protected $fillable = ['nama', 'deskripsi', 'harga', 'varian', 'foto', 'galeri_foto', 'status'];

    protected $casts = [
        'harga' => 'integer',
        'galeri_foto' => 'array',
    ];

    /**
     * Daftar seluruh URL foto produk (foto utama + foto galeri tambahan) untuk slideshow auto-layout.
     */
    public function galeriUrls(): array
    {
        $urls = [];
        if ($main = $this->image_url) {
            $urls[] = $main;
        }
        $extra = is_array($this->galeri_foto) ? $this->galeri_foto : [];
        foreach ($extra as $path) {
            $resolved = ImageUploadService::resolveUrl($path);
            if ($resolved && ! in_array($resolved, $urls, true)) {
                $urls[] = $resolved;
            }
        }
        return $urls;
    }

    public function tautanWhatsApp(?string $nomorWa = null): string
    {
        $raw = preg_replace('/[^0-9]/', '', (string) ($nomorWa ?: PengaturanSitus::aktif()->no_whatsapp_store ?: '6281264009911'));
        if (str_starts_with($raw, '0')) {
            $raw = '62' . substr($raw, 1);
        }
        $pesan = urlencode("Halo HIMASTI Store IT Del, saya ingin memesan produk \"{$this->nama}\" (Rp " . number_format($this->harga, 0, ',', '.') . "). Apakah masih tersedia?");
        return "https://wa.me/{$raw}?text={$pesan}";
    }
}
