<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $table = 'site_settings';

    protected $fillable = ['key', 'value'];

    public const CACHE_KEY = 'himasti_site_settings_map';

    /**
     * Daftar konfigurasi field Kontak & Media Sosial terpusat.
     * Menambah platform baru cukup menambah satu entri di array ini tanpa migrasi baru.
     */
    public const CONTACT_FIELDS = [
        'alamat_sekretariat' => [
            'label' => 'Alamat Sekretariat',
            'type' => 'textarea',
            'placeholder' => 'Contoh: Gedung 7 Ruang 712, Institut Teknologi Del, Sitoluama, Laguboti, Toba',
            'group' => 'kontak',
        ],
        'telepon' => [
            'label' => 'Nomor Telepon',
            'type' => 'text',
            'placeholder' => 'Contoh: +62 812-3456-7890',
            'group' => 'kontak',
        ],
        'email_resmi' => [
            'label' => 'Email Resmi',
            'type' => 'email',
            'placeholder' => 'Contoh: himasti@del.ac.id',
            'group' => 'kontak',
        ],
        'instagram_url' => [
            'label' => 'Instagram',
            'type' => 'url',
            'placeholder' => 'https://instagram.com/himasti.itdel',
            'group' => 'medsos',
            'icon' => 'instagram',
        ],
        'tiktok_url' => [
            'label' => 'TikTok',
            'type' => 'url',
            'placeholder' => 'https://www.tiktok.com/@himasti.itdel',
            'group' => 'medsos',
            'icon' => 'tiktok',
        ],
        'youtube_url' => [
            'label' => 'YouTube',
            'type' => 'url',
            'placeholder' => 'https://www.youtube.com/@himastiitdel',
            'group' => 'medsos',
            'icon' => 'youtube',
        ],
        'linkedin_url' => [
            'label' => 'LinkedIn',
            'type' => 'url',
            'placeholder' => 'https://www.linkedin.com/company/himasti-it-del',
            'group' => 'medsos',
            'icon' => 'linkedin',
        ],
        'prodi_url' => [
            'label' => 'Situs Prodi Informatika',
            'type' => 'url',
            'placeholder' => 'https://if.del.ac.id',
            'group' => 'tautan',
        ],
    ];

    public static function allCached(): array
    {
        try {
            if (! Schema::hasTable('site_settings')) {
                return self::emptyMap();
            }

            return Cache::remember(self::CACHE_KEY, 3600, function () {
                $defaults = self::emptyMap();
                $rows = static::query()->pluck('value', 'key')->all();
                foreach ($rows as $k => $v) {
                    $defaults[$k] = is_string($v) && trim($v) !== '' ? trim($v) : null;
                }
                return $defaults;
            });
        } catch (\Throwable $e) {
            return self::emptyMap();
        }
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $all = self::allCached();
        return $all[$key] ?? $default;
    }

    public static function saveMany(array $values): void
    {
        foreach (array_keys(self::CONTACT_FIELDS) as $key) {
            if (! array_key_exists($key, $values)) {
                continue;
            }
            $val = is_string($values[$key]) ? trim($values[$key]) : null;
            static::updateOrCreate(
                ['key' => $key],
                ['value' => $val !== '' ? $val : null]
            );
        }
        self::clearCache();
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function emptyMap(): array
    {
        $map = [];
        foreach (array_keys(self::CONTACT_FIELDS) as $key) {
            $map[$key] = null;
        }
        return $map;
    }
}
